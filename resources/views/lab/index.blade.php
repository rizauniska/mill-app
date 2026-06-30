@extends('layouts.app')

@section('title', 'Laboratorium')
@section('header', 'Antrian Laboratorium')

@section('content')
{{-- Filter Tanggal --}}
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('lab.index') }}" class="row align-items-end g-3">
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
                <a href="{{ route('lab.index', ['date' => today()->toDateString()]) }}" class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-calendar-event me-1"></i>Hari Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Antrian Lab --}}
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;" class="text-center">No. Antrian</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Waktu Rujukan</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 250px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visits as $v)
                        <tr>
                            <td class="text-center fw-bold fs-5 text-dark">
                                {{ $v->queue ? '#' . $v->queue->queue_number : '—' }}
                            </td>
                            <td>
                                <a href="{{ route('patients.show', $v->patient_id) }}" class="fw-semibold text-decoration-none">
                                    {{ $v->patient->medical_record_number }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $v->patient->name }}</div>
                                <div class="text-muted small">{{ $v->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}, {{ $v->patient->age }} th</div>
                            </td>
                            <td>
                                {{ $v->updated_at->translatedFormat('H:i') }} WIB
                            </td>
                            <td>
                                @if($v->status === Visit::STATUS_WAITING_LAB)
                                    <span class="badge bg-warning text-dark">Menunggu Pemeriksaan</span>
                                @else
                                    <span class="badge bg-success">Selesai Pemeriksaan</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($v->status === Visit::STATUS_WAITING_LAB)
                                    <a href="{{ route('lab.create', $v->id) }}" class="btn btn-sm btn-primary rounded-3">
                                        <i class="bi bi-pencil-square me-1"></i>Input Hasil Lab
                                    </a>
                                @else
                                    <a href="{{ route('lab.print', $v->id) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-3 me-1">
                                        <i class="bi bi-printer me-1"></i>Cetak Hasil
                                    </a>
                                    <a href="{{ route('visits.show', $v->id) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-clipboard-x fs-3 mb-2 d-block"></i>
                                Tidak ada antrian laboratorium untuk tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
