<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PatientRequest extends FormRequest
{
    /**
     * Tentukan apakah user memiliki akses untuk melakukan request ini.
     */
    public function authorize(): bool
    {
        return true; // Autentikasi dikelola via middleware rute
    }

    /**
     * Aturan validasi untuk request.
     */
    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:100',
            'nik'        => 'nullable|string|size:16|unique:patients,nik,' . ($this->route('patient') ? $this->route('patient')->id : 'NULL'),
            'birth_date' => 'required|date|before_or_equal:today',
            'gender'     => 'required|in:L,P',
            'address'    => 'required|string',
            'province'   => 'nullable|string|max:100',
            'city'       => 'nullable|string|max:100',
            'phone'      => 'required|string|max:20',
            'occupation' => 'nullable|string|max:100',
            'blood_type' => 'nullable|in:A,B,AB,O,TIDAK_TAHU',
            'old_medical_record_number' => 'nullable|string|max:50',
        ];
    }

    /**
     * Pesan kustom untuk kegagalan validasi.
     */
    public function messages(): array
    {
        return [
            'name.required'        => 'Nama Lengkap wajib diisi.',
            'nik.size'             => 'NIK harus berjumlah 16 digit.',
            'nik.unique'           => 'NIK ini sudah terdaftar.',
            'birth_date.required'  => 'Tanggal Lahir wajib diisi.',
            'birth_date.before'    => 'Tanggal Lahir tidak boleh di masa depan.',
            'gender.required'      => 'Jenis Kelamin wajib dipilih.',
            'address.required'     => 'Alamat lengkap wajib diisi.',
            'phone.required'       => 'Nomor HP wajib diisi.',
        ];
    }
}
