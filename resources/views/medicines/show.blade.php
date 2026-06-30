@extends('layouts.app')

@section('title', 'Detail Obat & Stok')
@section('header', 'Detail Obat & Stok')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary rounded-start-3 fw-semibold">
        <i class="bi bi-arrow-left me-2"></i>Katalog Obat
    </a>
    <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-warning text-white fw-semibold">
        <i class="bi bi-pencil-square me-2"></i>Ubah Data
    </a>
    <a href="{{ route('stock.in', ['medicine_id' => $medicine->id]) }}" class="btn btn-success rounded-end-3 text-white fw-semibold">
        <i class="bi bi-plus-circle me-2"></i>Tambah Stok Batch
    </a>
</div>
@endsection

@section('content')
<div class="row g-4">
    <!-- Profil Obat Card -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="bg-danger-subtle text-danger d-inline-flex p-3 rounded-circle mb-3">
                        <i class="bi bi-capsule fs-1"></i>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $medicine->name }}</h4>
                    <span class="badge bg-secondary rounded-pill px-3 py-1 mb-2">{{ $medicine->code }}</span>
                    
                    <div class="mt-2">
                        @if($medicine->total_stock <= $medicine->minimum_stock)
                            <span class="badge bg-danger p-2 d-block"><i class="bi bi-exclamation-triangle-fill me-1"></i>Stok Kritis (Stok &le; {{ $medicine->minimum_stock }})</span>
                        @else
                            <span class="badge bg-success p-2 d-block"><i class="bi bi-check-circle-fill me-1"></i>Stok Aman</span>
                        @endif
                    </div>
                </div>

                <hr class="text-muted">

                <div class="row g-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Jenis Obat</small>
                        <span class="fw-semibold text-dark">{{ $medicine->type_label }}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Satuan Kemasan</small>
                        <span class="fw-semibold text-dark">{{ $medicine->unit }}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Harga Jual</small>
                        <span class="fw-bold text-primary">Rp {{ number_format($medicine->selling_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Batas Stok Minimal</small>
                        <span class="fw-semibold text-dark">{{ $medicine->minimum_stock }} {{ $medicine->unit }}</span>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Total Stok Tersedia</small>
                        <span class="fw-bold text-dark fs-5">{{ $medicine->total_stock }} {{ $medicine->unit }}</span>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Deskripsi</small>
                        <span class="text-secondary fs-7">{{ $medicine->description ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Batches & Riwayat Mutasi -->
    <div class="col-12 col-md-8">
        <!-- Batches Obat -->
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-2 text-warning"></i>Daftar Batch Aktif (FIFO)</h5>
                <small class="text-muted">Batch obat akan diurutkan berdasarkan tanggal kedaluwarsa terdekat.</small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No. Batch</th>
                                <th>Tgl Kedaluwarsa</th>
                                <th>Harga Beli</th>
                                <th>Sisa Stok</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($medicine->batches->where('current_quantity', '>', 0) as $batch)
                                <tr>
                                    <td class="ps-4 fw-medium"><code>{{ $batch->batch_number }}</code></td>
                                    <td>{{ $batch->expiry_date->format('d-m-Y') }}</td>
                                    <td>{{ $batch->purchase_price ? 'Rp ' . number_format($batch->purchase_price, 0, ',', '.') : '-' }}</td>
                                    <td class="fw-bold text-primary">{{ $batch->current_quantity }} / {{ $batch->initial_quantity }} {{ $medicine->unit }}</td>
                                    <td class="pe-4">
                                        @if($batch->is_expired)
                                            <span class="badge bg-danger">EXPIRED</span>
                                        @elseif($batch->days_until_expiry <= \App\Models\Setting::getValue('expiry_warning_days', 90))
                                            <span class="badge bg-warning text-dark">{{ $batch->days_until_expiry }} Hari Lagi</span>
                                        @else
                                            <span class="badge bg-success">{{ $batch->days_until_expiry }} Hari Lagi</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Stok kosong. Silakan tambahkan stok baru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Riwayat Stok Keluar Masuk -->
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-2 text-info"></i>Riwayat Pergerakan Stok</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>No. Batch</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                                <th class="pe-4">Operator</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($medicine->stockMovements as $movement)
                                <tr>
                                    <td class="ps-4 text-secondary">{{ $movement->created_at->format('d-m-Y H:i') }}</td>
                                    <td><code>{{ $movement->batch->batch_number ?? '-' }}</code></td>
                                    <td>
                                        @if($movement->movement_type == 'in' || $movement->movement_type == 'return')
                                            <span class="badge bg-success-subtle text-success"><i class="bi bi-arrow-down-left me-1"></i>MASUK</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger"><i class="bi bi-arrow-up-right me-1"></i>KELUAR</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold {{ $movement->quantity > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                                    </td>
                                    <td class="fs-7 text-secondary">{{ $movement->notes }}</td>
                                    <td class="pe-4">{{ $movement->performer->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat mutasi stok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
