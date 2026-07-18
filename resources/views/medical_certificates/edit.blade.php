@extends('layouts.app')

@section('title', 'Ubah Surat Keterangan Berobat')
@section('header', 'Ubah Surat Keterangan Berobat')

@section('actions')
    <a href="{{ route('medical-certificates.show', $medicalCertificate->id) }}"
        class="btn btn-outline-secondary rounded-3 fw-semibold">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
@endsection

@push('css')
<style>
    /* =====================================================
       EDIT - SURAT KETERANGAN BEROBAT
       ===================================================== */

    /* ---------- Paper Preview (Tampilan A4 di layar) ---------- */
    .paper-preview-wrapper {
        overflow-x: auto;
    }

    #paperPreview {
        width: 794px;
        min-height: 1123px;
        background: #fff;
        border: 1px solid #d1d5db;
        box-shadow: 0 10px 32px rgba(15, 23, 42, .18);
        padding: 50px 80px;
        font-family: 'Times New Roman', Times, serif;
        font-size: 14px;
        line-height: 1.42;
        color: #000;
        margin: 0 auto;
        box-sizing: border-box;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }
</style>
@endpush

@section('content')
    <div class="row g-4">
        <div class="col-12 col-xl-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Ubah Data Surat:
                        {{ $medicalCertificate->certificate_number }}</h6>
                </div>
                <form id="certForm" action="{{ route('medical-certificates.update', $medicalCertificate->id) }}"
                    method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body px-4 pb-2">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Surat</label>
                            <input type="text" name="certificate_number" id="certificate_number"
                                class="form-control @error('certificate_number') is-invalid @enderror"
                                value="{{ old('certificate_number', $medicalCertificate->certificate_number) }}" required>
                            @error('certificate_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Surat</label>
                            <input type="text" name="certificate_date" id="certificate_date"
                                class="form-control datepicker @error('certificate_date') is-invalid @enderror"
                                value="{{ old('certificate_date', $medicalCertificate->certificate_date->toDateString()) }}"
                                required>
                        </div>

                        <hr class="my-3">
                        <p class="fw-semibold text-primary border-bottom pb-2 mb-3"><i class="bi bi-person me-2"></i>Data
                            Pasien</p>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="patient_name" id="patient_name" class="form-control"
                                value="{{ old('patient_name', $medicalCertificate->patient_name) }}" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label class="form-label fw-semibold">Umur (tahun)</label>
                                <input type="number" name="patient_age" id="patient_age" class="form-control"
                                    value="{{ old('patient_age', $medicalCertificate->patient_age) }}" min="0"
                                    max="150">
                            </div>
                            <div class="col">
                                <label class="form-label fw-semibold">Pekerjaan</label>
                                <input type="text" name="occupation" id="occupation" class="form-control"
                                    value="{{ old('occupation', $medicalCertificate->occupation) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="address" id="address" class="form-control" rows="2">{{ old('address', $medicalCertificate->address) }}</textarea>
                        </div>

                        <hr class="my-3">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kalimat Keterangan <span
                                    class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control" rows="5">{{ old('description', $medicalCertificate->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ditandatangani Oleh</label>
                            <input type="text" name="signed_by" id="signed_by" class="form-control"
                                value="{{ old('signed_by', $medicalCertificate->signed_by) }}">
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 px-4 pb-4 d-flex gap-2">
                        <button type="button" class="btn btn-outline-danger flex-fill" onclick="resetForm()"><i
                                class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
                        <button type="submit" class="btn btn-warning flex-fill fw-semibold"><i
                                class="bi bi-save me-1"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body d-flex justify-content-between align-items-center px-4 py-3">
                    <div>
                        <h6 class="fw-bold mb-0">Preview Surat A4</h6>
                        <small class="text-muted">Klik tombol Print untuk mencetak / simpan PDF.</small>
                    </div>
                    <a href="{{ route('medical-certificates.print', $medicalCertificate->id) }}" target="_blank"
                        class="btn btn-sm btn-success rounded-3">
                        <i class="bi bi-printer me-1"></i>Print / PDF
                    </a>
                </div>
            </div>
            <div class="paper-preview-wrapper">
                <div id="paperPreview">
                    @include('medical_certificates._letter_body', [
                        'medicalCertificate' => $medicalCertificate,
                        'clinicName' => $clinicName,
                        'clinicAddress' => $clinicAddress,
                        'clinicPhone' => $clinicPhone,
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        var namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober',
            'November', 'Desember'
        ];

        function formatTglIndonesia(isoDate) {
            if (!isoDate) return '-';
            var p = isoDate.split('-');
            var d = new Date(p[0], p[1] - 1, p[2]);
            return d.getDate() + ' ' + namaBulan[d.getMonth()] + ' ' + d.getFullYear();
        }

        function updatePreview() {
            document.getElementById('prev_nomor').textContent = 'Nomor: ' + (document.getElementById('certificate_number')
                .value || '-');
            document.getElementById('prev_nama').textContent = document.getElementById('patient_name').value || '-';
            var umur = document.getElementById('patient_age').value;
            document.getElementById('prev_umur').textContent = umur ? umur + ' tahun' : '-';
            document.getElementById('prev_pekerjaan').textContent = document.getElementById('occupation').value || '-';
            document.getElementById('prev_alamat').textContent = document.getElementById('address').value || '-';
            document.getElementById('prev_keterangan').textContent = document.getElementById('description').value || '-';
            var tgl = document.getElementById('certificate_date').value;
            document.getElementById('prev_tanggal').textContent = 'Banjarmasin, ' + formatTglIndonesia(tgl);
            document.getElementById('prev_ttd').textContent = document.getElementById('signed_by').value ||
                '(…………………………..)';;
        }

        function resetForm() {
            document.getElementById('certForm').reset();
            updatePreview();
        }

        ['certificate_number', 'certificate_date', 'patient_name', 'patient_age', 'occupation', 'address', 'description',
            'signed_by'
        ].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('input', updatePreview);
        });
        document.addEventListener('DOMContentLoaded', updatePreview);
    </script>
@endpush
