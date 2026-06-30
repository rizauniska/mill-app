@extends('layouts.app')

@section('title', 'Daftar Pasien')
@section('header', 'Daftar Pasien')

@section('actions')
<a href="{{ route('patients.create') }}" class="btn btn-primary rounded-3 fw-semibold">
    <i class="bi bi-person-plus-fill me-2"></i>Registrasi Pasien Baru
</a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="patients-table" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th>No. RM</th>
                        <th>RM Lama</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir (Umur)</th>
                        <th>No. HP</th>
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
    var table = $('#patients-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('patients.index') }}",
        columns: [
            { data: 'medical_record_number', name: 'medical_record_number', className: 'fw-bold text-primary' },
            { data: 'old_medical_record_number', name: 'old_medical_record_number', defaultContent: '-' },
            { data: 'nik', name: 'nik', defaultContent: '-' },
            { data: 'name', name: 'name', className: 'fw-semibold' },
            { data: 'gender', name: 'gender' },
            { data: 'birth_date', name: 'birth_date' },
            { data: 'phone', name: 'phone' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });

    // Delete Button Click Handler
    $('#patients-table').on('click', '.delete-btn', function() {
        var id = $(this).data('id');
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data pasien akan dihapus secara permanen dari daftar aktif!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/patients/" + id,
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
                        Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
