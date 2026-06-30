<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\LabTest;
use App\Models\LabResult;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LabResultController extends Controller
{
    /**
     * Tampilkan daftar antrian laboratorium.
     */
    public function index(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        // Antrian lab (kunjungan dengan status waiting_lab atau lab_done hari ini)
        $visits = Visit::with(['patient', 'queue', 'labResults'])
            ->whereDate('visit_date', $filterDate)
            ->whereIn('status', [Visit::STATUS_WAITING_LAB, Visit::STATUS_LAB_DONE])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('lab.index', compact('visits', 'filterDate'));
    }

    /**
     * Tampilkan form input hasil lab untuk kunjungan tertentu.
     */
    public function create(Visit $visit)
    {
        $visit->load(['patient']);
        $labTests = LabTest::where('is_active', true)->get();

        return view('lab.create', compact('visit', 'labTests'));
    }

    /**
     * Simpan hasil pemeriksaan laboratorium.
     */
    public function store(Request $request, Visit $visit)
    {
        $validated = $request->validate([
            'results' => 'required|array|min:1',
            'results.*.lab_test_id' => 'required|exists:lab_tests,id',
            'results.*.result_value' => 'required|string|max:100',
            'results.*.result_status' => 'required|in:normal,abnormal,critical',
            'results.*.notes' => 'nullable|string',
        ]);

        foreach ($validated['results'] as $res) {
            LabResult::create([
                'visit_id'      => $visit->id,
                'patient_id'    => $visit->patient_id,
                'lab_test_id'   => $res['lab_test_id'],
                'result_value'  => $res['result_value'],
                'result_status' => $res['result_status'],
                'notes'         => $res['notes'] ?? null,
                'examined_by'   => auth()->id(),
                'examined_at'   => now(),
            ]);
        }

        // Ubah status kunjungan ke lab_done, lalu otomatis kirim ke waiting_doctor (Menunggu Dokter)
        $visit->update(['status' => Visit::STATUS_WAITING_DOCTOR]);

        // Sinkronisasi status antrian ke waiting
        if ($visit->queue) {
            $visit->queue->update(['status' => 'waiting']);
        }

        return redirect()
            ->route('lab.index')
            ->with('success', 'Hasil pemeriksaan lab untuk pasien "' . $visit->patient->name . '" berhasil disimpan.');
    }

    /**
     * Cetak hasil pemeriksaan laboratorium.
     */
    public function print(Visit $visit)
    {
        $visit->load(['patient', 'labResults.labTest', 'labResults.examiner']);

        if ($visit->labResults->isEmpty()) {
            return redirect()->back()->with('error', 'Kunjungan ini tidak memiliki data hasil lab.');
        }

        return view('lab.print', compact('visit'));
    }
}
