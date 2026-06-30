@extends('layouts.app')

@section('title', 'Riwayat Penjualan Bebas')
@section('header', 'Riwayat Penjualan Bebas (OTC)')

@section('actions')
<a href="{{ route('otc-sales.create') }}" class="btn btn-primary rounded-3 fw-semibold">
    <i class="bi bi-cart-fill me-2"></i>Penjualan Baru
</a>
@endsection

@section('content')
{{-- Filter Tanggal --}}
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('otc-sales.index') }}" class="row align-items-end g-3">
            <div class="col-auto">
                <label class="form-label text-secondary fw-semibold mb-1">Tanggal</label>
                <input type="date" class="form-control" name="date" value="{{ $filterDate }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary rounded-3">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
            <div class="col-auto">
                <a href="{{ route('otc-sales.index', ['date' => today()->toDateString()]) }}" class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-calendar-event me-1"></i>Hari Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Transaksi --}}
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="otc-table" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>No. Transaksi</th>
                        <th>Waktu</th>
                        <th>Total Belanja</th>
                        <th>Metode Bayar</th>
                        <th>Kasir</th>
                        <th class="text-end" style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    var table = $('#otc-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('otc-sales.index') }}",
            data: function(d) {
                d.date = '{{ $filterDate }}';
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center text-muted' },
            { data: 'sale_number', name: 'sale_number' },
            { data: 'sale_date', name: 'sale_date', render: function(data) {
                return new Date(data).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
            }},
            { data: 'total_amount', name: 'total_amount', className: 'fw-bold text-dark' },
            { data: 'payment_method', name: 'payment_method' },
            { data: 'cashier.name', name: 'cashier.name' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
        ],
        order: [],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });
});
</script>
@endpush
