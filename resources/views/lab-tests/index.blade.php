@extends('layouts.app')

@section('title', 'Master Tes Laboratorium')
@section('header', 'Master Tes Laboratorium')

@section('actions')
<a href="{{ route('lab-tests.create') }}" class="btn btn-primary rounded-3 fw-semibold">
    <i class="bi bi-plus-circle me-2"></i>Tambah Jenis Tes Lab
</a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="lab-tests-table" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Pemeriksaan</th>
                        <th>Satuan</th>
                        <th>Nilai Normal</th>
                        <th>Tarif</th>
                        <th>Status</th>
                        <th style="width: 100px;">Aksi</th>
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
    var table = $('#lab-tests-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('lab-tests.index') }}",
        columns: [
            { data: 'code', name: 'code', className: 'fw-bold text-secondary' },
            { data: 'name', name: 'name', className: 'fw-semibold text-dark' },
            { data: 'unit', name: 'unit' },
            { data: 'normal_range', name: 'normal_range' },
            { data: 'price', name: 'price' },
            { data: 'is_active', name: 'is_active', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });

    // Delete Button Handler
    $('#lab-tests-table').on('click', '.delete-btn', function() {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Jenis tes lab ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/lab-tests/" + id,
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
                        var msg = err.responseJSON?.message || 'Terjadi kesalahan saat menghapus data.';
                        Swal.fire('Gagal!', msg, 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
