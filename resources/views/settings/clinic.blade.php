@extends('layouts.app')

@section('title', 'Pengaturan Klinik')
@section('header', 'Pengaturan Klinik')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-hospital me-2 text-primary"></i>Informasi & Konfigurasi Klinik</h6>
                <small class="text-muted">Data ini digunakan pada struk, laporan, dan seluruh modul sistem.</small>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('settings.clinic.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="fw-semibold text-muted text-uppercase mb-3 mt-2" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                        <i class="bi bi-building me-1"></i> Informasi Klinik
                    </h6>

                    <div class="mb-3">
                        <label for="clinic_name" class="form-label fw-semibold">Nama Klinik / Apotek <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('clinic_name') is-invalid @enderror"
                               id="clinic_name" name="clinic_name"
                               value="{{ old('clinic_name', $settings['clinic_name']) }}" required>
                        @error('clinic_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="clinic_address" class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea class="form-control @error('clinic_address') is-invalid @enderror"
                                  id="clinic_address" name="clinic_address" rows="3">{{ old('clinic_address', $settings['clinic_address']) }}</textarea>
                        @error('clinic_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="clinic_phone" class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" class="form-control @error('clinic_phone') is-invalid @enderror"
                                   id="clinic_phone" name="clinic_phone"
                                   value="{{ old('clinic_phone', $settings['clinic_phone']) }}"
                                   placeholder="0812-3456-7890">
                            @error('clinic_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="clinic_email" class="form-label fw-semibold">Email Klinik</label>
                            <input type="email" class="form-control @error('clinic_email') is-invalid @enderror"
                                   id="clinic_email" name="clinic_email"
                                   value="{{ old('clinic_email', $settings['clinic_email']) }}"
                                   placeholder="klinik@email.com">
                            @error('clinic_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="clinic_doctor" class="form-label fw-semibold">Nama Dokter / Penanggung Jawab</label>
                        <input type="text" class="form-control @error('clinic_doctor') is-invalid @enderror"
                               id="clinic_doctor" name="clinic_doctor"
                               value="{{ old('clinic_doctor', $settings['clinic_doctor']) }}"
                               placeholder="dr. Nama Dokter, Sp.XXX">
                        @error('clinic_doctor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-semibold text-muted text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                        <i class="bi bi-sliders me-1"></i> Konfigurasi Operasional
                    </h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="registration_fee" class="form-label fw-semibold">Biaya Pendaftaran (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('registration_fee') is-invalid @enderror"
                                       id="registration_fee" name="registration_fee"
                                       value="{{ old('registration_fee', $settings['registration_fee']) }}"
                                       min="0" step="1000">
                            </div>
                            @error('registration_fee')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="expiry_warning_days" class="form-label fw-semibold">
                                Peringatan Expired (hari sebelum) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('expiry_warning_days') is-invalid @enderror"
                                       id="expiry_warning_days" name="expiry_warning_days"
                                       value="{{ old('expiry_warning_days', $settings['expiry_warning_days']) }}"
                                       min="7" max="365">
                                <span class="input-group-text">hari</span>
                            </div>
                            <small class="text-muted">Obat yang expired dalam rentang ini akan muncul sebagai peringatan.</small>
                            @error('expiry_warning_days')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="receipt_footer_note" class="form-label fw-semibold">Catatan Kaki Struk / Nota</label>
                        <textarea class="form-control @error('receipt_footer_note') is-invalid @enderror"
                                  id="receipt_footer_note" name="receipt_footer_note" rows="2">{{ old('receipt_footer_note', $settings['receipt_footer_note']) }}</textarea>
                        @error('receipt_footer_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
