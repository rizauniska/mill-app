<?php

namespace App\Http\Controllers;

use App\Models\MedicalCertificate;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class MedicalCertificateController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $certs = MedicalCertificate::with('creator')->latest();

            return DataTables::of($certs)
                ->addColumn('action', function ($cert) {
                    return '
                        <div class="btn-group" role="group">
                            <a href="' . route('medical-certificates.show', $cert->id) . '" class="btn btn-sm btn-info text-white" title="Lihat"><i class="bi bi-eye"></i></a>
                            <a href="' . route('medical-certificates.print', $cert->id) . '" target="_blank" class="btn btn-sm btn-success text-white" title="Cetak"><i class="bi bi-printer"></i></a>
                            <a href="' . route('medical-certificates.edit', $cert->id) . '" class="btn btn-sm btn-warning text-white" title="Ubah"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="' . $cert->id . '" title="Hapus"><i class="bi bi-trash"></i></button>
                        </div>';
                })
                ->editColumn('certificate_date', function ($cert) {
                    return $cert->certificate_date_formatted;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('medical_certificates.index');
    }

    public function create(Request $request)
    {
        $date = today()->toDateString();
        $nextNumber = MedicalCertificate::generateCertificateNumber($date);

        // Optionally pre-fill from patient
        $patient = null;
        if ($request->patient_id) {
            $patient = Patient::find($request->patient_id);
        }

        // Load clinic settings
        $clinicName    = \App\Models\Setting::getValue('clinic_name', 'Klinik');
        $clinicAddress = \App\Models\Setting::getValue('clinic_address', '');
        $clinicPhone   = \App\Models\Setting::getValue('clinic_phone', '');

        return view('medical_certificates.create', compact('nextNumber', 'patient', 'clinicName', 'clinicAddress', 'clinicPhone', 'date'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'certificate_number' => 'required|string|max:50|unique:medical_certificates,certificate_number',
            'patient_id'         => 'nullable|exists:patients,id',
            'patient_name'       => 'required|string|max:100',
            'patient_age'        => 'nullable|integer|min:0|max:150',
            'occupation'         => 'nullable|string|max:100',
            'address'            => 'nullable|string',
            'certificate_date'   => 'required|date',
            'description'        => 'required|string',
            'signed_by'          => 'nullable|string|max:100',
        ]);

        $validated['created_by'] = Auth::id();

        $cert = MedicalCertificate::create($validated);

        return redirect()->route('medical-certificates.show', $cert->id)
            ->with('success', 'Surat Keterangan Berobat berhasil dibuat.');
    }

    public function show(MedicalCertificate $medicalCertificate)
    {
        $clinicName    = \App\Models\Setting::getValue('clinic_name', 'Klinik');
        $clinicAddress = \App\Models\Setting::getValue('clinic_address', '');
        $clinicPhone   = \App\Models\Setting::getValue('clinic_phone', '');

        return view('medical_certificates.show', compact('medicalCertificate', 'clinicName', 'clinicAddress', 'clinicPhone'));
    }

    public function edit(MedicalCertificate $medicalCertificate)
    {
        $clinicName    = \App\Models\Setting::getValue('clinic_name', 'Klinik');
        $clinicAddress = \App\Models\Setting::getValue('clinic_address', '');
        $clinicPhone   = \App\Models\Setting::getValue('clinic_phone', '');

        return view('medical_certificates.edit', compact('medicalCertificate', 'clinicName', 'clinicAddress', 'clinicPhone'));
    }

    public function update(Request $request, MedicalCertificate $medicalCertificate)
    {
        $validated = $request->validate([
            'certificate_number' => 'required|string|max:50|unique:medical_certificates,certificate_number,' . $medicalCertificate->id,
            'patient_name'       => 'required|string|max:100',
            'patient_age'        => 'nullable|integer|min:0|max:150',
            'occupation'         => 'nullable|string|max:100',
            'address'            => 'nullable|string',
            'certificate_date'   => 'required|date',
            'description'        => 'required|string',
            'signed_by'          => 'nullable|string|max:100',
        ]);

        $medicalCertificate->update($validated);

        return redirect()->route('medical-certificates.show', $medicalCertificate->id)
            ->with('success', 'Surat Keterangan Berobat berhasil diperbarui.');
    }

    public function destroy(MedicalCertificate $medicalCertificate)
    {
        $medicalCertificate->delete();
        return response()->json(['message' => 'Surat berhasil dihapus.']);
    }

    /**
     * Print view — standalone page optimized for printing.
     */
    public function print(MedicalCertificate $medicalCertificate)
    {
        $clinicName    = \App\Models\Setting::getValue('clinic_name', 'Klinik');
        $clinicAddress = \App\Models\Setting::getValue('clinic_address', '');
        $clinicPhone   = \App\Models\Setting::getValue('clinic_phone', '');

        return view('medical_certificates.print', compact('medicalCertificate', 'clinicName', 'clinicAddress', 'clinicPhone'));
    }

    /**
     * AJAX: get next certificate number for a given date.
     */
    public function nextNumber(Request $request)
    {
        $date = $request->date ?? today()->toDateString();
        return response()->json(['number' => MedicalCertificate::generateCertificateNumber($date)]);
    }
}
