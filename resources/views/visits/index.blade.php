@extends('layouts.app')

@section('title', 'Kunjungan Pasien')
@section('header', 'Daftar Kunjungan Pasien')

@section('content')
{{-- Filter Tanggal Kunjungan --}}
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('visits.index') }}" class="row align-items-end g-3">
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
                <a href="{{ route('visits.index', ['date' => today()->toDateString()]) }}" class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-calendar-event me-1"></i>Hari Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Kunjungan --}}
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="visits-table" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>No. Antrian</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Tipe Kunjungan</th>
                        <th>Status</th>
                        <th>Waktu Daftar</th>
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
    var table = $('#visits-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('visits.index') }}",
            data: function(d) {
                d.date = '{{ $filterDate }}';
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center text-muted' },
            { data: 'queue_num', name: 'queue_num', className: 'text-center' },
            { data: 'patient.medical_record_number', name: 'patient.medical_record_number' },
            { data: 'patient.name', name: 'patient.name', className: 'fw-semibold text-dark' },
            { data: 'visit_type', name: 'visit_type' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at', render: function(data) {
                return new Date(data).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            }},
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
    });
});
</script>
@endpush
