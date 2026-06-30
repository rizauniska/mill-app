@extends('layouts.app')

@section('title', 'Penerimaan Stok Baru (Stock In)')
@section('header', 'Penerimaan Stok Baru (Stock In)')

@section('actions')
<a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-box-seam me-2 text-success"></i>Form Penerimaan Stok (Batch Baru)</h5>
                <small class="text-muted">Gunakan form ini untuk merekam batch obat masuk, tanggal kedaluwarsa, dan kuantitas awal.</small>
            </div>
            
            <form action="{{ route('stock.in') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 8px;">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row g-3">
                        <!-- Pilih Obat -->
                        <div class="col-12">
                            <label for="medicine_id" class="form-label text-secondary fw-semibold">Pilih Obat <span class="text-danger">*</span></label>
                            <select class="form-select @error('medicine_id') is-invalid @enderror" id="medicine_id" name="medicine_id" required>
                                <option value="" disabled selected>Pilih Obat...</option>
                                @foreach($medicines as $medicine)
                                    <option value="{{ $medicine->id }}" {{ (request('medicine_id') == $medicine->id || old('medicine_id') == $medicine->id) ? 'selected' : '' }}>
                                        {{ $medicine->name }} ({{ $medicine->code }}) - Satuan: {{ $medicine->unit }}
                                    </option>
                                @endforeach
                            </select>
                            @error('medicine_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Nomor Batch -->
                        <div class="col-12 col-md-6">
                            <label for="batch_number" class="form-label text-secondary fw-semibold">Nomor Batch (Batch Number) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('batch_number') is-invalid @enderror" id="batch_number" name="batch_number" value="{{ old('batch_number') }}" placeholder="Contoh: B001" required>
                            @error('batch_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Tanggal Kedaluwarsa -->
                        <div class="col-12 col-md-6">
                            <label for="expiry_date" class="form-label text-secondary fw-semibold">Tanggal Kedaluwarsa (Expired) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker @error('expiry_date') is-invalid @enderror" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" placeholder="Pilih Tanggal Kedaluwarsa" required>
                            @error('expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Kuantitas Masuk -->
                        <div class="col-12 col-md-6">
                            <label for="initial_quantity" class="form-label text-secondary fw-semibold">Jumlah Kuantitas Masuk <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('initial_quantity') is-invalid @enderror" id="initial_quantity" name="initial_quantity" value="{{ old('initial_quantity') }}" placeholder="100" min="1" required>
                            @error('initial_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Harga Beli per Item (Opsional) -->
                        <div class="col-12 col-md-6">
                            <label for="purchase_price" class="form-label text-secondary fw-semibold">Harga Beli per Satuan (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('purchase_price') is-invalid @enderror" id="purchase_price" name="purchase_price" value="{{ old('purchase_price') }}" placeholder="10000" min="0">
                                @error('purchase_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Tanggal Penerimaan -->
                        <div class="col-12 col-md-6">
                            <label for="received_date" class="form-label text-secondary fw-semibold">Tanggal Penerimaan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker @error('received_date') is-invalid @enderror" id="received_date" name="received_date" value="{{ old('received_date', date('Y-m-d')) }}" required>
                            @error('received_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Catatan -->
                        <div class="col-12">
                            <label for="notes" class="form-label text-secondary fw-semibold">Catatan Tambahan (Opsional)</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2" placeholder="Contoh: Faktur No. 12345, Supplier Sehat Jaya">{{ old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light border-0 p-4 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary rounded-3">Batal</button>
                    <button type="submit" class="btn btn-success rounded-3 px-4 fw-semibold text-white">
                        <i class="bi bi-save me-2"></i>Simpan Stok Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
