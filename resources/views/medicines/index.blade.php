@extends('layouts.app')

@section('title', 'Daftar Obat')
@section('header', 'Daftar Obat')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('medicines.create') }}" class="btn btn-primary rounded-start-3 fw-semibold">
        <i class="bi bi-capsule me-2"></i>Tambah Obat Baru
    </a>
    <a href="{{ route('stock.in') }}" class="btn btn-success rounded-end-3 fw-semibold text-white">
        <i class="bi bi-plus-circle me-2"></i>Terima Stok Baru (Stock In)
    </a>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="medicines-table" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th>Kode Obat</th>
                        <th>Nama Obat</th>
                        <th>Jenis</th>
                        <th>Satuan</th>
                        <th>Harga Jual</th>
                        <th>Total Stok</th>
                        <th>Min Stok</th>
                        <th style="width: 120px;">Aksi</th>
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
    var table = $('#medicines-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('medicines.index') }}",
        columns: [
            { data: 'code', name: 'code', className: 'fw-bold text-secondary' },
            { data: 'name', name: 'name', className: 'fw-semibold text-dark' },
            { data: 'type', name: 'type' },
            { data: 'unit', name: 'unit' },
            { data: 'selling_price', name: 'selling_price' },
            { data: 'total_stock', name: 'total_stock', orderable: false, searchable: false },
            { data: 'minimum_stock', name: 'minimum_stock' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });

    // Delete Button Handler
    $('#medicines-table').on('click', '.delete-btn', function() {
        var id = $(this).data('id');
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data obat akan dihapus secara soft-delete!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/medicines/" + id,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if(response.success) {
                            Swal.fire('Terhapus!', response.message, 'success');
                            table.ajax.reload();
                        }
                    },
                    error: function(err) {
                        Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data obat.', 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
