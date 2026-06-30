@extends('layouts.app')

@section('title', 'Detail Penjualan Bebas')
@section('header', 'Detail Penjualan Bebas (OTC)')

@section('actions')
<a href="{{ route('otc-sales.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold me-1">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
<a href="{{ route('otc-sales.print', $otcSale->id) }}" target="_blank" class="btn btn-success rounded-3 fw-semibold">
    <i class="bi bi-printer me-2"></i>Cetak Struk
</a>
@endsection

@section('content')
<div class="row g-4">
    {{-- Ringkasan Penjualan --}}
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">Ringkasan Transaksi</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="mb-4">
                    <span class="text-muted d-block small">Nomor Transaksi</span>
                    <h4 class="fw-bold text-dark mb-0">{{ $otcSale->sale_number }}</h4>
                </div>

                <ul class="list-group list-group-flush small mb-3">
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Tanggal</span>
                        <span class="fw-semibold text-dark">{{ $otcSale->sale_date->translatedFormat('d M Y H:i') }} WIB</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Kasir</span>
                        <span class="fw-semibold text-dark">{{ $otcSale->cashier->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Metode Pembayaran</span>
                        <span class="badge {{ $otcSale->payment_method === 'cash' ? 'bg-success' : 'bg-primary' }} px-2.5 py-1">
                            {{ $otcSale->payment_method === 'cash' ? 'Tunai' : 'Transfer' }}
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Uang Diterima</span>
                        <span class="fw-semibold text-dark">Rp {{ number_format($otcSale->paid_amount, 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Kembalian</span>
                        <span class="fw-semibold text-success">Rp {{ number_format($otcSale->change_amount, 0, ',', '.') }}</span>
                    </li>
                </ul>

                @if($otcSale->notes)
                    <div class="p-3 bg-light rounded-4 border border-light mt-3 small">
                        <h6 class="fw-bold text-dark mb-1">Catatan:</h6>
                        <p class="mb-0 text-secondary">{{ $otcSale->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Detail Item Belanja --}}
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">Item Obat Dibeli</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Obat</th>
                                <th>Batch</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($otcSale->items as $index => $item)
                                <tr>
                                    <td class="text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="fw-semibold text-dark">{{ $item->medicine->name }}</span>
                                    </td>
                                    <td>
                                        @if($item->batch)
                                            <span class="badge bg-light text-dark border border-secondary-subtle">
                                                {{ $item->batch->batch_number }} (Exp: {{ $item->batch->expiry_date->translatedFormat('M Y') }})
                                            </span>
                                        @else
                                            <span class="text-muted fst-italic">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->quantity }} {{ $item->medicine->unit }}</td>
                                    <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold text-dark">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="table-light border-top">
                                <td colspan="5" class="text-end fw-bold py-3 fs-6">Total Belanja:</td>
                                <td class="text-end fw-black text-primary py-3 fs-5">
                                    Rp {{ number_format($otcSale->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
