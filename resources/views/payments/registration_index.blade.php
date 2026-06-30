@extends('layouts.app')

@section('title', 'Kasir Pendaftaran')
@section('header', 'Kasir Pendaftaran & Tindakan')

@section('content')
{{-- Filter Tanggal --}}
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('payments.registration') }}" class="row align-items-end g-3">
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
                <a href="{{ route('payments.registration', ['date' => today()->toDateString()]) }}" class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-calendar-event me-1"></i>Hari Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Antrian Pembayaran --}}
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;" class="text-center">No. Antrian</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Tagihan Layanan</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 250px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $regFee = (float) \App\Models\Setting::getValue('registration_fee', 15000);
                    @endphp
                    @forelse($visits as $v)
                        @php
                            // Cek apa saja yang belum dibayar
                            $unpaidItems = [];
                            
                            // 1. Registrasi
                            if (!$v->patient->is_registered && !$v->registration_fee_paid) {
                                $unpaidItems[] = 'Pendaftaran';
                            }
                            
                            // 2. Lab
                            foreach ($v->labResults as $lr) {
                                $isPaid = \App\Models\PaymentItem::where('item_type', 'lab_test')
                                    ->where('item_id', $lr->lab_test_id)
                                    ->whereHas('payment', function($q) use ($v) { $q->where('visit_id', $v->id); })
                                    ->exists();
                                if (!$isPaid) {
                                    $unpaidItems[] = 'Lab (' . $lr->labTest->name . ')';
                                }
                            }
                            
                            // 3. Fisioterapi
                            foreach ($v->physiotherapyRecords as $pr) {
                                $isPaid = \App\Models\PaymentItem::where('item_type', 'physiotherapy')
                                    ->where('item_id', $pr->physiotherapy_service_id)
                                    ->whereHas('payment', function($q) use ($v) { $q->where('visit_id', $v->id); })
                                    ->exists();
                                if (!$isPaid) {
                                    $unpaidItems[] = 'Fisioterapi (' . $pr->service->name . ')';
                                }
                            }
                            
                            // Ambil riwayat pembayaran registrasi kunjungan ini jika ada
                            $regPayment = $v->payments->where('cashier_type', 'registration')->first();
                        @endphp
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
                                @if(count($unpaidItems) > 0)
                                    <ul class="list-unstyled mb-0 small text-danger">
                                        @foreach($unpaidItems as $item)
                                            <li><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-success small fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Lunas</span>
                                @endif
                            </td>
                            <td>
                                @if(count($unpaidItems) > 0)
                                    <span class="badge bg-warning text-dark">Belum Lunas</span>
                                @else
                                    <span class="badge bg-success">Lunas</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if(count($unpaidItems) > 0)
                                    <a href="{{ route('payments.registration.pay', $v->id) }}" class="btn btn-sm btn-primary rounded-3">
                                        <i class="bi bi-cash me-1"></i>Proses Bayar
                                    </a>
                                @else
                                    @if($regPayment)
                                        <a href="{{ route('payments.print', $regPayment->id) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-3 me-1">
                                            <i class="bi bi-printer me-1"></i>Cetak Struk
                                        </a>
                                    @endif
                                    <a href="{{ route('visits.show', $v->id) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-cash-stack fs-3 mb-2 d-block"></i>
                                Tidak ada antrian pembayaran registrasi untuk tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
