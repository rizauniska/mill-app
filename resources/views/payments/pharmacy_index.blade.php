@extends('layouts.app')

@section('title', 'Kasir Apotek')
@section('header', 'Kasir Apotek & Resep')

@section('content')
{{-- Filter Tanggal --}}
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('payments.pharmacy') }}" class="row align-items-end g-3">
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
                <a href="{{ route('payments.pharmacy', ['date' => today()->toDateString()]) }}" class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-calendar-event me-1"></i>Hari Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Info Alur --}}
<div class="alert border-0 rounded-4 mb-4 d-flex align-items-start gap-3" style="background:linear-gradient(135deg,#e8f4fd,#d6eaf8);">
    <i class="bi bi-info-circle-fill fs-5 text-info mt-1"></i>
    <div class="small">
        <strong>Alur Kasir Apotek:</strong><br>
        <span class="text-muted">
            Dokter buat resep
            &rarr; Apoteker <strong>isi &amp; siapkan obat</strong> <span class="badge bg-info text-dark">Siap Diserahkan</span>
            &rarr; Apoteker <strong>serahkan ke pasien</strong> <span class="badge bg-success">Sudah Diserahkan</span>
            &rarr; Kasir <strong>proses pembayaran</strong>
        </span><br>
        <span class="text-danger fw-semibold"><i class="bi bi-exclamation-triangle me-1"></i>Obat harus diserahkan terlebih dahulu sebelum bisa diproses pembayarannya.</span>
    </div>
</div>

{{-- Tabel Antrian Pembayaran Apotek --}}
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;" class="text-center">No. Antrian</th>
                        <th>No. Resep</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Total Obat</th>
                        <th>Status Resep</th>
                        <th>Status Bayar</th>
                        <th class="text-end" style="width:240px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prescriptions as $p)
                        @php
                            $payment     = \App\Models\Payment::where('visit_id', $p->visit_id)
                                               ->where('cashier_type', 'pharmacy')->first();
                            $isPaid      = $payment !== null;
                            $isDispensed = $p->status === 'dispensed';
                        @endphp
                        <tr>
                            <td class="text-center fw-bold fs-5 text-dark">
                                {{ $p->visit && $p->visit->queue ? '#'.$p->visit->queue->queue_number : '—' }}
                            </td>
                            <td><span class="fw-semibold text-primary">{{ $p->prescription_number }}</span></td>
                            <td>
                                <a href="{{ route('patients.show', $p->patient_id) }}" class="fw-semibold text-decoration-none">
                                    {{ $p->patient->medical_record_number }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $p->patient->name }}</div>
                                <div class="text-muted small">{{ $p->patient->phone }}</div>
                            </td>
                            <td class="fw-bold text-dark">Rp {{ number_format($p->total_amount, 0, ',', '.') }}</td>
                            {{-- Status resep --}}
                            <td>
                                @if($p->status === 'ready')
                                    <span class="badge bg-info text-dark">
                                        <i class="bi bi-hourglass-split me-1"></i>Siap Diserahkan
                                    </span>
                                @elseif($p->status === 'dispensed')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Sudah Diserahkan
                                    </span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($p->status) }}</span>
                                @endif
                            </td>
                            {{-- Status bayar --}}
                            <td>
                                @if($isPaid)
                                    <span class="badge bg-success"><i class="bi bi-cash-coin me-1"></i>Lunas</span>
                                @elseif($isDispensed)
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Belum Dibayar</span>
                                @else
                                    <span class="badge bg-light text-muted border">Tunggu Serah Obat</span>
                                @endif
                            </td>
                            {{-- Aksi --}}
                            <td class="text-end">
                                @if($isPaid)
                                    <a href="{{ route('payments.print', $payment->id) }}" target="_blank"
                                       class="btn btn-sm btn-outline-success rounded-3 me-1">
                                        <i class="bi bi-printer me-1"></i>Struk
                                    </a>
                                    <a href="{{ route('prescriptions.show', $p->id) }}"
                                       class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @elseif($isDispensed)
                                    <a href="{{ route('payments.pharmacy.pay', $p->id) }}"
                                       class="btn btn-sm btn-primary rounded-3 me-1">
                                        <i class="bi bi-cash me-1"></i>Proses Bayar
                                    </a>
                                    <a href="{{ route('prescriptions.show', $p->id) }}"
                                       class="btn btn-sm btn-outline-secondary rounded-3">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @else
                                    <a href="{{ route('prescriptions.show', $p->id) }}"
                                       class="btn btn-sm btn-outline-warning rounded-3">
                                        <i class="bi bi-box-arrow-up me-1"></i>Serahkan Obat Dulu
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-prescription fs-2 mb-2 d-block opacity-50"></i>
                                <p class="mb-0">Tidak ada antrian resep untuk tanggal ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
