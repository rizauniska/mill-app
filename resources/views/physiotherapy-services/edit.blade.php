@extends('layouts.app')

@section('title', 'Ubah Layanan Fisioterapi')
@section('header', 'Ubah Layanan Fisioterapi')

@section('actions')
<a href="{{ route('physiotherapy-services.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-bandaid me-2 text-success"></i>Ubah Data Layanan Fisioterapi</h5>
                <small class="text-muted">Perbarui informasi layanan fisioterapi.</small>
            </div>

            <form action="{{ route('physiotherapy-services.update', $physiotherapyService->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Nama Layanan -->
                        <div class="col-12">
                            <label for="name" class="form-label text-secondary fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $physiotherapyService->name) }}" placeholder="Contoh: Terapi Panas / Infrared" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Tarif -->
                        <div class="col-12">
                            <label for="price" class="form-label text-secondary fw-semibold">Tarif (Rupiah) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $physiotherapyService->price) }}" placeholder="75000" min="0" required>
                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $physiotherapyService->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-secondary" for="is_active">Status Aktif</label>
                            </div>
                            <small class="text-muted">Nonaktifkan jika layanan ini tidak tersedia sementara.</small>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light border-0 p-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('physiotherapy-services.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Perbarui Layanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
