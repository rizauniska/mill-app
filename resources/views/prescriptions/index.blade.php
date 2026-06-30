@extends('layouts.app')

@section('title', 'Resep Masuk')
@section('header', 'Antrian Resep Apotek')

@section('content')
{{-- Filter Tanggal --}}
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('prescriptions.index') }}" class="row align-items-end g-3">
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
                <a href="{{ route('prescriptions.index', ['date' => today()->toDateString()]) }}" class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-calendar-event me-1"></i>Hari Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Antrian Resep --}}
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="prescriptions-table" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>No. Resep</th>
                        <th>No. Antrian</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Waktu Masuk</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 250px;">Aksi</th>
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
    var table = $('#prescriptions-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('prescriptions.index') }}",
            data: function(d) {
                d.date = '{{ $filterDate }}';
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center text-muted' },
            { data: 'prescription_number', name: 'prescription_number' },
            { data: 'queue_num', name: 'queue_num', className: 'text-center' },
            { data: 'patient.medical_record_number', name: 'patient.medical_record_number' },
            { data: 'patient.name', name: 'patient.name', className: 'fw-semibold text-dark' },
            { data: 'created_at', name: 'created_at', render: function(data) {
                return new Date(data).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            }},
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
        ],
        order: [],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });

    // Dispense / Serahkan Obat Handler
    $('#prescriptions-table').on('click', '.dispense-btn', function() {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Serahkan Obat?',
            text: "Sistem akan mengurangi stok obat otomatis berdasarkan batch dengan metode FIFO.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Serahkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/prescriptions/" + id + "/dispense",
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Berhasil!', response.message, 'success');
                            table.ajax.reload();
                        }
                    },
                    error: function(err) {
                        var msg = err.responseJSON?.message || 'Terjadi kesalahan saat pemotongan stok.';
                        Swal.fire('Gagal Potong Stok!', msg, 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
