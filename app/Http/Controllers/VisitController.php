<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Patient;
use App\Models\LabResult;
use App\Models\PhysiotherapyService;
use App\Models\PhysiotherapyRecord;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class VisitController extends Controller
{
    /**
     * Tampilkan daftar kunjungan.
     */
    public function index(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        if ($request->ajax()) {
            $visits = Visit::with(['patient', 'queue'])
                ->whereDate('visit_date', $filterDate)
                ->orderBy('created_at', 'desc');

            return DataTables::of($visits)
                ->addIndexColumn()
                ->editColumn('visit_type', function ($v) {
                    return $v->visit_type === 'examination' 
                        ? '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">Pemeriksaan</span>' 
                        : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Permintaan Obat</span>';
                })
                ->editColumn('status', function ($v) {
                    $labels = Visit::statuses();
                    $label = $labels[$v->status] ?? $v->status;
                    
                    $class = match ($v->status) {
                        Visit::STATUS_REGISTERED       => 'bg-secondary',
                        Visit::STATUS_WAITING_LAB      => 'bg-warning text-dark',
                        Visit::STATUS_LAB_DONE         => 'bg-info text-white',
                        Visit::STATUS_WAITING_DOCTOR   => 'bg-primary',
                        Visit::STATUS_WITH_DOCTOR      => 'bg-dark',
                        Visit::STATUS_DOCTOR_DONE      => 'bg-secondary',
                        Visit::STATUS_WAITING_PHARMACY => 'bg-warning text-dark',
                        Visit::STATUS_AT_PHARMACY      => 'bg-info text-white',
                        Visit::STATUS_COMPLETED        => 'bg-success',
                        Visit::STATUS_CANCELLED        => 'bg-danger',
                        default                        => 'bg-secondary',
                    };

                    return '<span class="badge ' . $class . '">' . $label . '</span>';
                })
                ->addColumn('queue_num', function ($v) {
                    return $v->queue ? '<span class="fw-bold text-dark">#' . $v->queue->queue_number . '</span>' : '<span class="text-muted">—</span>';
                })
                ->addColumn('action', function ($v) {
                    $buttons = '<a href="' . route('visits.show', $v->id) . '" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i> Detail</a>';
                    return $buttons;
                })
                ->rawColumns(['visit_type', 'status', 'queue_num', 'action'])
                ->make(true);
        }

        return view('visits.index', compact('filterDate'));
    }

    /**
     * Tampilkan detail kunjungan.
     */
    public function show(Visit $visit)
    {
        $visit->load(['patient', 'queue', 'labResults.labTest', 'physiotherapyRecords.service', 'prescriptions.items.medicine', 'payments']);
        
        // Cek hasil lab terakhir (≤ 30 hari)
        $validLabResults = LabResult::with('labTest')
            ->where('patient_id', $visit->patient_id)
            ->where('valid_until', '>=', today())
            ->get();

        $physiotherapyServices = PhysiotherapyService::where('is_active', true)->get();

        return view('visits.show', compact('visit', 'validLabResults', 'physiotherapyServices'));
    }

    /**
     * Update status kunjungan secara manual.
     */
    public function updateStatus(Request $request, Visit $visit)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(Visit::statuses())),
        ]);

        $visit->update(['status' => $validated['status']]);

        // Auto-create prescription if referred to pharmacy
        if ($validated['status'] === Visit::STATUS_WAITING_PHARMACY) {
            if (!$visit->prescriptions()->exists()) {
                Prescription::create([
                    'prescription_number' => Prescription::generatePrescriptionNumber(),
                    'visit_id'            => $visit->id,
                    'patient_id'          => $visit->patient_id,
                    'status'              => 'pending',
                    'notes'               => 'Otomatis dibuat dari Pemeriksaan Dokter',
                ]);
            }
        }

        // Sinkronisasi status antrian jika relevan
        if ($visit->queue) {
            $queueStatus = match ($validated['status']) {
                Visit::STATUS_WAITING_DOCTOR => 'waiting',
                Visit::STATUS_WITH_DOCTOR    => 'serving',
                Visit::STATUS_DOCTOR_DONE    => 'done',
                Visit::STATUS_CANCELLED      => 'skipped',
                default                      => null,
            };

            if ($queueStatus) {
                $visit->queue->update(['status' => $queueStatus]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Status kunjungan berhasil diubah ke: ' . Visit::statuses()[$validated['status']],
        ]);
    }

    /**
     * Update catatan keluhan, diagnosis, dan rekam medis dokter.
     */
    public function updateNotes(Request $request, Visit $visit)
    {
        $validated = $request->validate([
            'complaint'    => 'nullable|string',
            'diagnosis'    => 'nullable|string',
            'doctor_notes' => 'nullable|string',
        ]);

        $visit->update($validated);

        return redirect()
            ->route('visits.show', $visit->id)
            ->with('success', 'Catatan medis kunjungan berhasil diperbarui.');
    }

    /**
     * Tambahkan rekaman tindakan fisioterapi ke kunjungan.
     */
    public function addPhysiotherapy(Request $request, Visit $visit)
    {
        $validated = $request->validate([
            'physiotherapy_service_id' => 'required|exists:physiotherapy_services,id',
            'notes'                    => 'nullable|string',
        ]);

        $service = PhysiotherapyService::findOrFail($validated['physiotherapy_service_id']);

        PhysiotherapyRecord::create([
            'visit_id'                 => $visit->id,
            'patient_id'               => $visit->patient_id,
            'physiotherapy_service_id' => $service->id,
            'performed_at'             => now(),
            'notes'                    => $validated['notes'],
        ]);

        return redirect()
            ->route('visits.show', $visit->id)
            ->with('success', 'Tindakan Fisioterapi "' . $service->name . '" berhasil ditambahkan.');
    }
}
