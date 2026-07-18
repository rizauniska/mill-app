@extends('layouts.app')

@section('title', 'Surat Keterangan Berobat')
@section('header', 'Surat Keterangan Berobat')

@section('actions')
    <div class="d-flex gap-2">
        <a href="{{ route('medical-certificates.print', $medicalCertificate->id) }}" target="_blank"
            class="btn btn-success rounded-3 fw-semibold">
            <i class="bi bi-printer me-2"></i>Cetak / PDF
        </a>
        <a href="{{ route('medical-certificates.edit', $medicalCertificate->id) }}"
            class="btn btn-warning rounded-3 fw-semibold">
            <i class="bi bi-pencil-square me-2"></i>Ubah
        </a>
        <a href="{{ route('medical-certificates.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
@endsection

@push('css')
<style>
    /* =====================================================
       SHOW - SURAT KETERANGAN BEROBAT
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
        padding: 50px 62px;
        font-family: 'Times New Roman', Times, serif;
        font-size: 14px;
        line-height: 1.42;
        color: #000;
        margin: 0 auto 30px;
        box-sizing: border-box;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }
</style>
@endpush

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-xxl-10">
            <div class="card border-0 shadow-sm rounded-4 mb-3 p-3">
                <div class="d-flex gap-3 align-items-center">
                    <i class="bi bi-file-earmark-check-fill text-success fs-1"></i>
                    <div>
                        <h6 class="fw-bold mb-0">{{ $medicalCertificate->certificate_number }}</h6>
                        <small class="text-muted">Dibuat: {{ $medicalCertificate->created_at->format('d M Y H:i') }} oleh
                            {{ $medicalCertificate->creator?->name }}</small>
                    </div>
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
