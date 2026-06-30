<?php

namespace App\Http\Controllers;

use App\Models\MedicationRequest;
use App\Models\Visit;
use App\Models\VisitQueue;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MedicationRequestController extends Controller
{
    /**
     * Tampilkan daftar permintaan obat.
     */
    public function index(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        $requests = MedicationRequest::with(['patient', 'visit'])
            ->whereDate('created_at', $filterDate)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('medication-requests.index', compact('requests', 'filterDate'));
    }

    /**
     * Daftarkan permintaan obat baru (tanpa pemeriksaan langsung).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'    => 'required|exists:patients,id',
            'request_notes' => 'nullable|string',
        ]);

        // Buat Visit dengan tipe medication_request
        $visit = Visit::create([
            'patient_id'     => $validated['patient_id'],
            'visit_date'     => today(),
            'visit_type'     => Visit::TYPE_MEDICATION_REQUEST,
            'status'         => Visit::STATUS_REGISTERED,
            'created_by'     => auth()->id(),
        ]);

        // Buat MedicationRequest
        MedicationRequest::create([
            'visit_id'        => $visit->id,
            'patient_id'      => $validated['patient_id'],
            'request_notes'   => $validated['request_notes'],
            'doctor_decision' => MedicationRequest::DECISION_PENDING,
            'created_by'      => auth()->id(),
        ]);

        return redirect()
            ->route('medication-requests.index')
            ->with('success', 'Permintaan obat baru berhasil didaftarkan. Menunggu keputusan dokter.');
    }

    /**
     * Simpan keputusan dokter untuk permintaan obat.
     */
    public function decide(Request $request, MedicationRequest $medicationRequest)
    {
        $validated = $request->validate([
            'doctor_decision' => 'required|in:approved,rejected,suggest_examination',
            'doctor_notes'    => 'nullable|string',
        ]);

        $medicationRequest->update([
            'doctor_decision' => $validated['doctor_decision'],
            'doctor_notes'    => $validated['doctor_notes'] ?? null,
            'decided_at'      => now(),
        ]);

        $visit = $medicationRequest->visit;

        if ($validated['doctor_decision'] === 'approved') {
            // Ubah status visit ke Menunggu Apotek
            $visit->update(['status' => Visit::STATUS_WAITING_PHARMACY]);

            // Auto-create prescription
            Prescription::create([
                'prescription_number' => Prescription::generatePrescriptionNumber(),
                'visit_id'            => $visit->id,
                'patient_id'          => $visit->patient_id,
                'status'              => 'pending',
                'notes'               => 'Otomatis dibuat dari Permintaan Obat: ' . $validated['doctor_notes'],
            ]);

            $message = 'Permintaan obat disetujui. Resep telah dibuat di Apotek.';
        } elseif ($validated['doctor_decision'] === 'rejected') {
            // Ubah status visit ke Batal
            $visit->update(['status' => Visit::STATUS_CANCELLED]);

            $message = 'Permintaan obat ditolak.';
        } else {
            // Disarankan Pemeriksaan: konversi ke examination, buat antrian dokter
            $visit->update([
                'visit_type' => Visit::TYPE_EXAMINATION,
                'status'     => Visit::STATUS_WAITING_DOCTOR,
            ]);

            // Generate queue
            $queueNumber = VisitQueue::getNextQueueNumber(today());
            VisitQueue::create([
                'visit_id'     => $visit->id,
                'queue_date'   => today(),
                'queue_number' => $queueNumber,
                'status'       => 'waiting',
            ]);

            $message = 'Dokter menyarankan pemeriksaan langsung. Pasien dialihkan ke Antrian Dokter #' . $queueNumber . '.';
        }

        return redirect()
            ->route('medication-requests.index')
            ->with('success', $message);
    }
}
