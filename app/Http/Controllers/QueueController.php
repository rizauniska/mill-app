<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\VisitQueue;
use App\Models\Patient;
use Illuminate\Http\Request;
use Carbon\Carbon;

class QueueController extends Controller
{
    /**
     * Tampilkan antrian hari ini.
     */
    public function index(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        $queues = VisitQueue::with(['visit.patient'])
            ->whereDate('queue_date', $filterDate)
            ->orderBy('queue_number', 'asc')
            ->get();

        // Statistik antrian
        $stats = [
            'total'   => $queues->count(),
            'waiting' => $queues->where('status', 'waiting')->count(),
            'called'  => $queues->where('status', 'called')->count(),
            'serving' => $queues->where('status', 'serving')->count(),
            'done'    => $queues->where('status', 'done')->count(),
            'skipped' => $queues->where('status', 'skipped')->count(),
        ];

        // Antrian yang sedang dilayani sekarang
        $currentServing = $queues->whereIn('status', ['called', 'serving'])->first();

        return view('queues.index', compact('queues', 'stats', 'currentServing', 'filterDate'));
    }

    /**
     * Daftarkan pasien walk-in langsung ke antrian (tanpa reservasi).
     */
    public function walkIn(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'visit_type' => 'required|in:examination,medication_request',
        ]);

        $patient = Patient::findOrFail($validated['patient_id']);

        // Buat Visit
        $visit = Visit::create([
            'patient_id' => $patient->id,
            'visit_date' => today(),
            'visit_type' => $validated['visit_type'],
            'status'     => Visit::STATUS_REGISTERED,
            'created_by' => auth()->id(),
        ]);

        // Buat antrian
        $queueNumber = VisitQueue::getNextQueueNumber(today());
        VisitQueue::create([
            'visit_id'     => $visit->id,
            'queue_date'   => today(),
            'queue_number' => $queueNumber,
            'status'       => 'waiting',
        ]);

        return redirect()
            ->route('queues.index')
            ->with('success', 'Pasien ' . $patient->name . ' berhasil didaftarkan. Nomor antrian: ' . $queueNumber);
    }

    /**
     * Panggil antrian berikutnya.
     */
    public function call(VisitQueue $queue)
    {
        if ($queue->status !== 'waiting') {
            return response()->json([
                'success' => false,
                'message' => 'Antrian ini tidak dalam status menunggu.'
            ], 422);
        }

        $queue->update([
            'status'    => 'called',
            'called_at' => now(),
        ]);

        // Update visit status
        $queue->visit->update(['status' => Visit::STATUS_WAITING_DOCTOR]);

        return response()->json([
            'success'      => true,
            'message'      => 'Antrian #' . $queue->queue_number . ' dipanggil.',
            'queue_number' => $queue->queue_number,
        ]);
    }

    /**
     * Tandai antrian sedang dilayani.
     */
    public function serve(VisitQueue $queue)
    {
        if ($queue->status !== 'called') {
            return response()->json([
                'success' => false,
                'message' => 'Antrian ini belum dipanggil.'
            ], 422);
        }

        $queue->update([
            'status'    => 'serving',
            'served_at' => now(),
        ]);

        $queue->visit->update(['status' => Visit::STATUS_WITH_DOCTOR]);

        return response()->json([
            'success' => true,
            'message' => 'Antrian #' . $queue->queue_number . ' sedang dilayani.',
        ]);
    }

    /**
     * Tandai antrian selesai.
     */
    public function done(VisitQueue $queue)
    {
        if (!in_array($queue->status, ['called', 'serving'])) {
            return response()->json([
                'success' => false,
                'message' => 'Antrian ini tidak bisa ditandai selesai.'
            ], 422);
        }

        $queue->update(['status' => 'done']);
        $queue->visit->update(['status' => Visit::STATUS_DOCTOR_DONE]);

        return response()->json([
            'success' => true,
            'message' => 'Antrian #' . $queue->queue_number . ' selesai.',
        ]);
    }

    /**
     * Lewati antrian.
     */
    public function skip(VisitQueue $queue)
    {
        if ($queue->status !== 'waiting') {
            return response()->json([
                'success' => false,
                'message' => 'Antrian ini tidak bisa dilewati.'
            ], 422);
        }

        $queue->update(['status' => 'skipped']);

        return response()->json([
            'success' => true,
            'message' => 'Antrian #' . $queue->queue_number . ' dilewati.',
        ]);
    }

    /**
     * Cari pasien untuk pendaftaran walk-in (AJAX).
     */
    public function searchPatient(Request $request)
    {
        $search = $request->get('q', '');

        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $patients = Patient::search($search)
            ->select('id', 'medical_record_number', 'name', 'phone', 'gender')
            ->limit(10)
            ->get();

        return response()->json($patients);
    }
}
