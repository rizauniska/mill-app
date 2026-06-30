@extends('layouts.app')

@section('title', 'Reservasi WA')
@section('header', 'Daftar Reservasi')

@section('actions')
<a href="{{ route('reservations.create') }}" class="btn btn-primary rounded-3 fw-semibold">
    <i class="bi bi-whatsapp me-2"></i>Input Reservasi Baru
</a>
@endsection

@section('content')
{{-- Filter Tanggal --}}
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reservations.index') }}" class="row align-items-end g-3">
            <div class="col-auto">
                <label class="form-label text-secondary fw-semibold mb-1">Tanggal Kunjungan</label>
                <input type="date" class="form-control" name="date" value="{{ $filterDate }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary rounded-3">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
            <div class="col-auto">
                <a href="{{ route('reservations.index', ['date' => today()->toDateString()]) }}" class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-calendar-event me-1"></i>Hari Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Reservasi --}}
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="reservations-table" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>No. Telepon</th>
                        <th>Tgl. Kunjungan</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th style="width: 180px;">Aksi</th>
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
    var table = $('#reservations-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('reservations.index') }}",
            data: function(d) {
                d.date = '{{ $filterDate }}';
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center text-muted' },
            { data: 'rm_number', name: 'rm_number', orderable: false, searchable: false },
            { data: 'patient_name', name: 'patient_name', className: 'fw-semibold text-dark' },
            { data: 'phone', name: 'phone' },
            { data: 'visit_date', name: 'visit_date' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'notes', name: 'notes', defaultContent: '<span class="text-muted">—</span>' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });

    // Check-In Handler
    $('#reservations-table').on('click', '.checkin-btn', function() {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Check-In Pasien?',
            text: "Pasien akan didaftarkan ke antrian hari ini.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-box-arrow-in-right"></i> Ya, Check-In!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/reservations/" + id + "/check-in",
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                html: response.message + '<br><span class="fs-1 fw-bold text-primary">#' + response.queue_number + '</span>',
                                icon: 'success'
                            });
                            table.ajax.reload();
                        }
                    },
                    error: function(err) {
                        var msg = err.responseJSON?.message || 'Terjadi kesalahan.';
                        Swal.fire('Gagal!', msg, 'error');
                    }
                });
            }
        });
    });

    // Cancel Handler
    $('#reservations-table').on('click', '.cancel-btn', function() {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Batalkan Reservasi?',
            text: "Reservasi ini akan dibatalkan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Batalkan!',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/reservations/" + id + "/cancel",
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Dibatalkan!', response.message, 'success');
                            table.ajax.reload();
                        }
                    },
                    error: function(err) {
                        var msg = err.responseJSON?.message || 'Terjadi kesalahan.';
                        Swal.fire('Gagal!', msg, 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
