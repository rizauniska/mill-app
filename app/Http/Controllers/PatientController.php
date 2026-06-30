<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatientRequest;
use App\Models\Patient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PatientController extends Controller
{
    /**
     * Tampilkan daftar pasien.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $patients = Patient::query();
            
            return DataTables::of($patients)
                ->addColumn('action', function ($patient) {
                    return '
                        <div class="btn-group" role="group">
                            <a href="' . route('patients.show', $patient->id) . '" class="btn btn-sm btn-info text-white" title="Detail Riwayat"><i class="bi bi-eye"></i></a>
                            <a href="' . route('patients.edit', $patient->id) . '" class="btn btn-sm btn-warning text-white" title="Ubah Data"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="' . $patient->id . '" title="Hapus"><i class="bi bi-trash"></i></button>
                        </div>';
                })
                ->editColumn('gender', function ($patient) {
                    return $patient->gender_label;
                })
                ->editColumn('birth_date', function ($patient) {
                    return $patient->birth_date ? $patient->birth_date->format('d-m-Y') . ' (' . $patient->age . ' Thn)' : '-';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('patients.index');
    }

    /**
     * Tampilkan form registrasi pasien baru.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Simpan registrasi pasien baru ke database.
     */
    public function store(PatientRequest $request)
    {
        $validated = $request->validated();
        
        // Auto-generate Nomor RM baru
        $validated['medical_record_number'] = Patient::generateMedicalRecordNumber();
        $validated['is_registered'] = false; // Belum bayar biaya pendaftaran (pendaftaran pasien baru Rp15.000)

        $patient = Patient::create($validated);

        return redirect()
            ->route('patients.show', $patient->id)
            ->with('success', 'Pasien baru berhasil didaftarkan dengan Nomor Rekam Medis: ' . $patient->medical_record_number);
    }

    /**
     * Tampilkan detail rekam medis dan riwayat klinis pasien.
     */
    public function show(Patient $patient)
    {
        // Eager load all histories
        $patient->load([
            'visits.queue',
            'visits.payments',
            'labResults.labTest',
            'labResults.examiner',
            'prescriptions.items.medicine',
            'prescriptions.items.batch',
            'physiotherapyRecords.service',
            'payments.items',
            'medicationRequests'
        ]);

        return view('patients.show', compact('patient'));
    }

    /**
     * Tampilkan form edit data pasien.
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update data pasien di database.
     */
    public function update(PatientRequest $request, Patient $patient)
    {
        $validated = $request->validated();
        
        $patient->update($validated);

        return redirect()
            ->route('patients.show', $patient->id)
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    /**
     * Hapus pasien secara soft delete.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pasien berhasil dihapus (Soft Delete).'
        ]);
    }
}
