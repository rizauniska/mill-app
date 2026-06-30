<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Patient;
use App\Models\Visit;
use App\Models\VisitQueue;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class ReservationController extends Controller
{
    /**
     * Tampilkan daftar reservasi.
     */
    public function index(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        if ($request->ajax()) {
            $reservations = Reservation::with('patient')
                ->whereDate('visit_date', $filterDate)
                ->orderBy('created_at', 'asc');

            return DataTables::of($reservations)
                ->addIndexColumn()
                ->editColumn('visit_date', function ($res) {
                    return $res->visit_date->translatedFormat('d M Y');
                })
                ->editColumn('status', function ($res) {
                    return match ($res->status) {
                        'reserved'    => '<span class="badge bg-primary">Reservasi</span>',
                        'checked_in'  => '<span class="badge bg-success">Check-In</span>',
                        'cancelled'   => '<span class="badge bg-danger">Batal</span>',
                        'rescheduled' => '<span class="badge bg-warning text-dark">Dijadwalkan Ulang</span>',
                        default       => '<span class="badge bg-secondary">' . $res->status . '</span>',
                    };
                })
                ->addColumn('rm_number', function ($res) {
                    return $res->patient
                        ? '<a href="' . route('patients.show', $res->patient_id) . '" class="fw-semibold text-decoration-none">' . $res->patient->medical_record_number . '</a>'
                        : '<span class="text-muted fst-italic">Belum terdaftar</span>';
                })
                ->addColumn('action', function ($res) {
                    $buttons = '';
                    if ($res->status === 'reserved') {
                        $buttons .= '<button type="button" class="btn btn-sm btn-success checkin-btn me-1" data-id="' . $res->id . '" title="Check-In"><i class="bi bi-box-arrow-in-right"></i> Check-In</button>';
                        $buttons .= '<button type="button" class="btn btn-sm btn-danger cancel-btn" data-id="' . $res->id . '" title="Batalkan"><i class="bi bi-x-circle"></i></button>';
                    }
                    return $buttons ?: '<span class="text-muted">—</span>';
                })
                ->rawColumns(['status', 'rm_number', 'action'])
                ->make(true);
        }

        return view('reservations.index', compact('filterDate'));
    }

    /**
     * Tampilkan form buat reservasi baru.
     */
    public function create()
    {
        return view('reservations.create');
    }

    /**
     * Simpan reservasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'   => 'nullable|exists:patients,id',
            'patient_name' => 'required|string|max:100',
            'phone'        => 'required|string|max:20',
            'visit_date'   => 'required|date|after_or_equal:today',
            'notes'        => 'nullable|string',
        ]);

        $validated['status']     = 'reserved';
        $validated['created_by'] = auth()->id();

        $reservation = Reservation::create($validated);

        return redirect()
            ->route('reservations.index', ['date' => $validated['visit_date']])
            ->with('success', 'Reservasi atas nama "' . $reservation->patient_name . '" berhasil disimpan.');
    }

    /**
     * Cari pasien terdaftar (AJAX autocomplete).
     */
    public function searchPatient(Request $request)
    {
        $search = $request->get('q', '');

        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $patients = Patient::search($search)
            ->select('id', 'medical_record_number', 'name', 'phone')
            ->limit(10)
            ->get();

        return response()->json($patients);
    }

    /**
     * Check-in: ubah status reservasi & buat Visit + Queue.
     */
    public function checkIn(Reservation $reservation)
    {
        if ($reservation->status !== 'reserved') {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi ini tidak dalam status "reserved".'
            ], 422);
        }

        // Pastikan pasien sudah terdaftar. Jika belum, buat pasien baru.
        $patient = $reservation->patient;
        if (!$patient) {
            $patient = Patient::create([
                'medical_record_number' => Patient::generateMedicalRecordNumber(),
                'name'                  => $reservation->patient_name,
                'phone'                 => $reservation->phone,
                'gender'                => 'L', // Default, bisa diubah nanti
                'is_registered'         => false,
            ]);
            $reservation->update(['patient_id' => $patient->id]);
        }

        // Update status reservasi
        $reservation->update(['status' => 'checked_in']);

        // Buat Visit baru
        $visit = Visit::create([
            'patient_id'     => $patient->id,
            'reservation_id' => $reservation->id,
            'visit_date'     => today(),
            'visit_type'     => 'examination',
            'status'         => Visit::STATUS_REGISTERED,
            'created_by'     => auth()->id(),
        ]);

        // Buat antrian
        $queueNumber = VisitQueue::getNextQueueNumber(today());
        VisitQueue::create([
            'visit_id'     => $visit->id,
            'queue_date'   => today(),
            'queue_number' => $queueNumber,
            'status'       => 'waiting',
        ]);

        return response()->json([
            'success'      => true,
            'message'      => 'Check-in berhasil! Nomor antrian: ' . $queueNumber,
            'queue_number' => $queueNumber,
        ]);
    }

    /**
     * Batalkan reservasi.
     */
    public function cancel(Reservation $reservation)
    {
        if ($reservation->status !== 'reserved') {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi ini sudah tidak bisa dibatalkan.'
            ], 422);
        }

        $reservation->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dibatalkan.',
        ]);
    }
}
