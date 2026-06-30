@extends('layouts.app')

@section('title', 'Ubah Jenis Tes Lab')
@section('header', 'Ubah Jenis Tes Lab')

@section('actions')
<a href="{{ route('lab-tests.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-heart-pulse me-2 text-danger"></i>Ubah Data Tes Laboratorium</h5>
                <small class="text-muted">Perbarui informasi jenis pemeriksaan laboratorium.</small>
            </div>

            <form action="{{ route('lab-tests.update', $labTest->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Kode Tes Lab -->
                        <div class="col-12 col-md-6">
                            <label for="code" class="form-label text-secondary fw-semibold">Kode Tes <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $labTest->code) }}" placeholder="Contoh: HB-001" required>
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Nama Pemeriksaan -->
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label text-secondary fw-semibold">Nama Pemeriksaan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $labTest->name) }}" placeholder="Contoh: Hemoglobin" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Satuan -->
                        <div class="col-12 col-md-4">
                            <label for="unit" class="form-label text-secondary fw-semibold">Satuan</label>
                            <input type="text" class="form-control @error('unit') is-invalid @enderror" id="unit" name="unit" value="{{ old('unit', $labTest->unit) }}" placeholder="g/dL, mg/dL, U/L">
                            @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Nilai Normal -->
                        <div class="col-12 col-md-4">
                            <label for="normal_range" class="form-label text-secondary fw-semibold">Nilai Normal</label>
                            <input type="text" class="form-control @error('normal_range') is-invalid @enderror" id="normal_range" name="normal_range" value="{{ old('normal_range', $labTest->normal_range) }}" placeholder="Contoh: 12-16">
                            @error('normal_range')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Tarif -->
                        <div class="col-12 col-md-4">
                            <label for="price" class="form-label text-secondary fw-semibold">Tarif (Rupiah) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $labTest->price) }}" placeholder="50000" min="0" required>
                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $labTest->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-secondary" for="is_active">Status Aktif</label>
                            </div>
                            <small class="text-muted">Nonaktifkan jika jenis tes ini tidak tersedia sementara.</small>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light border-0 p-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('lab-tests.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Perbarui Tes Lab
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
