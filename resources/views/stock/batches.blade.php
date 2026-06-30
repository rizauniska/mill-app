@extends('layouts.app')

@section('title', 'Stok per Batch')
@section('header', 'Stok per Batch')

@section('actions')
<a href="{{ route('stock.in') }}" class="btn btn-success rounded-3 fw-semibold text-white">
    <i class="bi bi-plus-circle me-2"></i>Terima Stok Baru (Stock In)
</a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="batches-table" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th>Nama Obat</th>
                        <th>No. Batch</th>
                        <th>Sisa Stok</th>
                        <th>Harga Beli</th>
                        <th>Tanggal Expired</th>
                        <th>Status / Sisa Hari</th>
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
    $('#batches-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('stock.batches') }}",
        columns: [
            { data: 'medicine_name', name: 'medicine.name', className: 'fw-semibold text-dark' },
            { data: 'batch_number', name: 'batch_number', className: 'fw-bold' },
            { data: 'current_quantity', name: 'current_quantity', className: 'text-primary fw-bold' },
            { data: 'purchase_price', name: 'purchase_price' },
            { data: 'expiry_date', name: 'expiry_date' },
            { data: 'status', name: 'status', orderable: false, searchable: false }
        ],
        order: [[4, 'asc']], // Order by expiry date
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });
});
</script>
@endpush
