@extends('layouts.app')

@section('title', 'Ubah Data Obat')
@section('header', 'Ubah Data Obat')

@section('actions')
<a href="{{ route('medicines.show', $medicine->id) }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Batal
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-pencil-square me-2 text-warning"></i>Form Ubah Data Obat: {{ $medicine->code }}</h5>
                <small class="text-muted">Perbarui data detail obat di bawah ini.</small>
            </div>
            
            <form action="{{ route('medicines.update', $medicine->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Kode Obat -->
                        <div class="col-12 col-md-6">
                            <label for="code" class="form-label text-secondary fw-semibold">Kode Obat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $medicine->code) }}" required>
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Tipe / Jenis Obat -->
                        <div class="col-12 col-md-6">
                            <label for="type" class="form-label text-secondary fw-semibold">Jenis Obat <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="jadi" {{ old('type', $medicine->type) == 'jadi' ? 'selected' : '' }}>Obat Jadi</option>
                                <option value="racikan" {{ old('type', $medicine->type) == 'racikan' ? 'selected' : '' }}>Obat Racikan</option>
                                <option value="suntik" {{ old('type', $medicine->type) == 'suntik' ? 'selected' : '' }}>Obat Suntik</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Nama Obat -->
                        <div class="col-12">
                            <label for="name" class="form-label text-secondary fw-semibold">Nama Obat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $medicine->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Satuan -->
                        <div class="col-12 col-md-4">
                            <label for="unit" class="form-label text-secondary fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('unit') is-invalid @enderror" id="unit" name="unit" value="{{ old('unit', $medicine->unit) }}" required>
                            @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Harga Jual -->
                        <div class="col-12 col-md-4">
                            <label for="selling_price" class="form-label text-secondary fw-semibold">Harga Jual (Rupiah) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('selling_price') is-invalid @enderror" id="selling_price" name="selling_price" value="{{ old('selling_price', (int)$medicine->selling_price) }}" min="0" required>
                                @error('selling_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Batas Stok Minimum -->
                        <div class="col-12 col-md-4">
                            <label for="minimum_stock" class="form-label text-secondary fw-semibold">Batas Stok Minimal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('minimum_stock') is-invalid @enderror" id="minimum_stock" name="minimum_stock" value="{{ old('minimum_stock', $medicine->minimum_stock) }}" min="0" required>
                            @error('minimum_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="col-12">
                            <label for="description" class="form-label text-secondary fw-semibold">Deskripsi / Indikasi (Opsional)</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $medicine->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light border-0 p-4 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-warning rounded-3 px-4 fw-semibold text-white">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
