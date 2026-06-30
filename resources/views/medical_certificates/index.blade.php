@extends('layouts.app')

@section('title', 'Surat Keterangan Berobat')
@section('header', 'Surat Keterangan Berobat')

@section('actions')
<a href="{{ route('medical-certificates.create') }}" class="btn btn-primary rounded-3 fw-semibold">
    <i class="bi bi-plus-lg me-2"></i>Buat Surat Baru
</a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center gap-2">
        <i class="bi bi-file-earmark-medical-fill text-primary fs-5"></i>
        <h5 class="fw-bold mb-0">Daftar Surat Keterangan Berobat</h5>
    </div>
    <div class="card-body px-4 pb-4">
        <table id="certsTable" class="table table-hover table-bordered align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>Nomor Surat</th>
                    <th>Nama Pasien</th>
                    <th>Umur</th>
                    <th>Tanggal Surat</th>
                    <th>Dibuat Oleh</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function () {
    var table = $('#certsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("medical-certificates.index") }}',
        columns: [
            { data: 'certificate_number', name: 'certificate_number' },
            { data: 'patient_name', name: 'patient_name' },
            { data: 'patient_age', name: 'patient_age', render: function(d) { return d ? d + ' thn' : '-'; } },
            { data: 'certificate_date', name: 'certificate_date' },
            { data: 'creator.name', name: 'creator.name', defaultContent: '-' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' },
        ],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
        order: [[3, 'desc']],
    });

    // Delete confirmation
    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Surat?',
            text: 'Surat ini akan dihapus secara permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, Hapus'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/medical-certificates/' + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function () {
                        toastr.success('Surat berhasil dihapus.');
                        table.ajax.reload();
                    },
                    error: function () {
                        toastr.error('Gagal menghapus surat.');
                    }
                });
            }
        });
    });
});
</script>
@endpush
