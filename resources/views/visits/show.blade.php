@extends('layouts.app')

@section('title', 'Detail Kunjungan')
@section('header', 'Detail Kunjungan Pasien')

@section('actions')
<a href="{{ route('visits.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
{{-- Alert Hasil Lab Valid --}}
@if($validLabResults->isNotEmpty())
<div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-warning"></i>
    <div>
        <strong class="text-dark">Peringatan Hasil Lab:</strong> Pasien ini memiliki hasil pemeriksaan lab yang masih berlaku (berlaku 30 hari sejak pemeriksaan):
        <ul class="mb-0 mt-1 small text-dark">
            @foreach($validLabResults as $lr)
                <li>{{ $lr->labTest->name }}: <strong>{{ $lr->result_value }} {{ $lr->labTest->unit }}</strong> (Pemeriksaan: {{ $lr->examined_at->translatedFormat('d M Y') }} - Berlaku s.d {{ $lr->valid_until->translatedFormat('d M Y') }})</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<div class="row g-4">
    {{-- Profil Pasien & Status --}}
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">Profil Pasien</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="text-center mb-4">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 70px; height: 70px;">
                        <i class="bi bi-person-fill fs-2 text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $visit->patient->name }}</h5>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill fw-semibold">
                        {{ $visit->patient->medical_record_number }}
                    </span>
                </div>

                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">NIK</span>
                        <span class="fw-semibold text-dark">{{ $visit->patient->nik ?? '—' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Jenis Kelamin</span>
                        <span class="fw-semibold text-dark">{{ $visit->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Umur / Tgl. Lahir</span>
                        <span class="fw-semibold text-dark">{{ $visit->patient->age }} tahun / {{ $visit->patient->birth_date ? $visit->patient->birth_date->translatedFormat('d M Y') : '—' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">No. Telepon</span>
                        <span class="fw-semibold text-dark">{{ $visit->patient->phone ?? '—' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Golongan Darah</span>
                        <span class="fw-semibold text-dark">{{ $visit->patient->blood_type ?? '—' }}</span>
                    </li>
                    <li class="list-group-item px-0 bg-transparent">
                        <span class="text-muted d-block mb-1">Alamat</span>
                        <span class="fw-semibold text-dark">{{ $visit->patient->address ?? '—' }}</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Status Kunjungan --}}
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">Status & Alur Kunjungan</h5>
            </div>
            <div class="card-body px-4 pb-4">
                {{-- Status Badge --}}
                <div class="d-flex align-items-center mb-3">
                    <div class="text-muted me-2">Status Saat Ini:</div>
                    @php
                        $labels = Visit::statuses();
                        $label = $labels[$visit->status] ?? $visit->status;
                        $class = match ($visit->status) {
                            Visit::STATUS_REGISTERED       => 'bg-secondary',
                            Visit::STATUS_WAITING_LAB      => 'bg-warning text-dark',
                            Visit::STATUS_LAB_DONE         => 'bg-info text-white',
                            Visit::STATUS_WAITING_DOCTOR   => 'bg-primary',
                            Visit::STATUS_WITH_DOCTOR      => 'bg-dark',
                            Visit::STATUS_DOCTOR_DONE      => 'bg-secondary',
                            Visit::STATUS_WAITING_PHARMACY => 'bg-warning text-dark',
                            Visit::STATUS_AT_PHARMACY      => 'bg-info text-white',
                            Visit::STATUS_COMPLETED        => 'bg-success',
                            Visit::STATUS_CANCELLED        => 'bg-danger',
                            default                        => 'bg-secondary',
                        };
                    @endphp
                    <span class="badge {{ $class }} px-3 py-2 fs-6 rounded-pill fw-semibold">{{ $label }}</span>
                </div>

                {{-- Visual Progress Stepper --}}
                @php
                    $steps = [
                        ['status' => Visit::STATUS_REGISTERED,       'label' => 'Terdaftar',         'icon' => 'bi-clipboard-check'],
                        ['status' => Visit::STATUS_WAITING_DOCTOR,   'label' => 'Menunggu Dokter',   'icon' => 'bi-person-badge'],
                        ['status' => Visit::STATUS_WITH_DOCTOR,      'label' => 'Dengan Dokter',     'icon' => 'bi-stethoscope'],
                        ['status' => Visit::STATUS_WAITING_PHARMACY, 'label' => 'Menunggu Apotek',   'icon' => 'bi-prescription'],
                        ['status' => Visit::STATUS_COMPLETED,        'label' => 'Selesai',           'icon' => 'bi-check-circle-fill'],
                    ];
                    $currentOrder = match($visit->status) {
                        Visit::STATUS_REGISTERED       => 0,
                        Visit::STATUS_WAITING_LAB      => 1,
                        Visit::STATUS_LAB_DONE         => 2,
                        Visit::STATUS_WAITING_DOCTOR   => 2,
                        Visit::STATUS_WITH_DOCTOR      => 3,
                        Visit::STATUS_DOCTOR_DONE      => 3,
                        Visit::STATUS_WAITING_PHARMACY => 4,
                        Visit::STATUS_AT_PHARMACY      => 4,
                        Visit::STATUS_COMPLETED        => 5,
                        Visit::STATUS_CANCELLED        => -1,
                        default                        => 0,
                    };
                @endphp
                <div class="d-flex flex-column gap-2 mb-4 mt-2">
                    @foreach($steps as $i => $step)
                        @php
                            $isDone   = $currentOrder > $i;
                            $isCurrent = $currentOrder === $i;
                            $iconColor = $isDone ? 'text-success' : ($isCurrent ? 'text-primary' : 'text-muted');
                            $lineColor = $isDone ? 'border-success' : 'border-secondary-subtle';
                        @endphp
                        <div class="d-flex align-items-center gap-3">
                            <div class="flex-shrink-0 position-relative" style="width:36px;text-align:center;">
                                <i class="bi {{ $step['icon'] }} fs-5 {{ $iconColor }}"></i>
                                @if(!$loop->last)
                                    <div class="border-start border-2 {{ $lineColor }} position-absolute" style="left:50%;top:100%;height:14px;transform:translateX(-50%);"></div>
                                @endif
                            </div>
                            <span class="small {{ $isCurrent ? 'fw-bold text-primary' : ($isDone ? 'text-success' : 'text-muted') }}">
                                {{ $step['label'] }}
                            </span>
                            @if($isCurrent)<span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-auto small">Sekarang</span>@endif
                            @if($isDone)<i class="bi bi-check-lg text-success ms-auto"></i>@endif
                        </div>
                    @endforeach
                </div>

                {{-- Context-Sensitive Action Buttons --}}
                @if($visit->status !== Visit::STATUS_COMPLETED && $visit->status !== Visit::STATUS_CANCELLED)
                <div class="d-grid gap-2">
                    @if(in_array($visit->status, [Visit::STATUS_REGISTERED, Visit::STATUS_LAB_DONE, Visit::STATUS_WAITING_LAB]))
                        <button type="button" class="btn btn-outline-warning text-dark rounded-3 fw-semibold update-status-btn" data-status="{{ Visit::STATUS_WAITING_LAB }}">
                            <i class="bi bi-heart-pulse me-2"></i>Rujuk ke Laboratorium
                        </button>
                        <button type="button" class="btn btn-primary rounded-3 fw-semibold update-status-btn" data-status="{{ Visit::STATUS_WAITING_DOCTOR }}">
                            <i class="bi bi-person-badge me-2"></i>Rujuk ke Dokter
                        </button>
                    @endif
                    @if(in_array($visit->status, [Visit::STATUS_WAITING_DOCTOR, Visit::STATUS_WITH_DOCTOR, Visit::STATUS_DOCTOR_DONE]))
                        <button type="button" class="btn btn-primary rounded-3 fw-semibold update-status-btn" data-status="{{ Visit::STATUS_WITH_DOCTOR }}">
                            <i class="bi bi-stethoscope me-2"></i>Sedang Diperiksa Dokter
                        </button>
                        <button type="button" class="btn btn-success rounded-3 fw-semibold update-status-btn" data-status="{{ Visit::STATUS_WAITING_PHARMACY }}">
                            <i class="bi bi-prescription me-2"></i>Rujuk ke Apotek (Buat Resep)
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-3 fw-semibold update-status-btn" data-status="{{ Visit::STATUS_COMPLETED }}">
                            <i class="bi bi-check-circle me-2"></i>Selesai (Tanpa Resep)
                        </button>
                    @endif
                    @if(in_array($visit->status, [Visit::STATUS_WAITING_PHARMACY, Visit::STATUS_AT_PHARMACY]))
                        <a href="{{ route('prescriptions.index') }}" class="btn btn-success rounded-3 fw-semibold">
                            <i class="bi bi-prescription me-2"></i>Lihat Resep di Apotek
                        </a>
                        <button type="button" class="btn btn-outline-secondary rounded-3 fw-semibold update-status-btn" data-status="{{ Visit::STATUS_COMPLETED }}">
                            <i class="bi bi-check-circle me-2"></i>Tandai Selesai
                        </button>
                    @endif
                    <hr class="my-1">
                    <button type="button" class="btn btn-outline-danger rounded-3 fw-semibold update-status-btn" data-status="{{ Visit::STATUS_CANCELLED }}">
                        <i class="bi bi-x-circle me-2"></i>Batalkan Kunjungan
                    </button>
                </div>
                @else
                    <div class="alert alert-{{ $visit->status === Visit::STATUS_COMPLETED ? 'success' : 'danger' }} rounded-3 mb-0 py-2 px-3 small text-center">
                        <i class="bi bi-{{ $visit->status === Visit::STATUS_COMPLETED ? 'check-circle-fill' : 'x-circle-fill' }} me-2"></i>
                        Kunjungan ini telah <strong>{{ $visit->status === Visit::STATUS_COMPLETED ? 'selesai' : 'dibatalkan' }}</strong>.
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Catatan Medis, Lab, Fisioterapi --}}
    <div class="col-12 col-lg-8">
        {{-- Form Catatan Medis --}}
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-file-earmark-medical text-primary me-2"></i>Catatan Medis Pasien
                </h5>
                <small class="text-muted">Masukkan keluhan, diagnosis, atau catatan pemeriksaan fisik dokter dari kertas status.</small>
            </div>
            <form action="{{ route('visits.update-notes', $visit->id) }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="complaint" class="form-label text-secondary fw-semibold">Keluhan Pasien</label>
                        <textarea class="form-control" name="complaint" id="complaint" rows="2" placeholder="Keluhan utama pasien...">{{ old('complaint', $visit->complaint) }}</textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="diagnosis" class="form-label text-secondary fw-semibold">Diagnosis</label>
                            <textarea class="form-control" name="diagnosis" id="diagnosis" rows="3" placeholder="Diagnosis penyakit...">{{ old('diagnosis', $visit->diagnosis) }}</textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="doctor_notes" class="form-label text-secondary fw-semibold">Catatan Tambahan Dokter / Fisik</label>
                            <textarea class="form-control" name="doctor_notes" id="doctor_notes" rows="3" placeholder="Tensi, suhu badan, rekomendasi tindakan...">{{ old('doctor_notes', $visit->doctor_notes) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 p-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Simpan Catatan Medis
                    </button>
                </div>
            </form>
        </div>

        {{-- Tindakan Fisioterapi --}}
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-activity text-success me-2"></i>Tindakan Fisioterapi
                </h5>
                <button type="button" class="btn btn-sm btn-outline-success rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#physioModal">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Tindakan
                </button>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tindakan</th>
                                <th>Tarif</th>
                                <th>Waktu Tindakan</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($visit->physiotherapyRecords as $record)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $record->service->name }}</td>
                                    <td>Rp {{ number_format($record->service->price, 0, ',', '.') }}</td>
                                    <td>{{ $record->performed_at ? $record->performed_at->translatedFormat('d M Y H:i') : '—' }}</td>
                                    <td>{{ $record->notes ?? '<span class="text-muted fst-italic">Tidak ada catatan</span>' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada tindakan fisioterapi dalam kunjungan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pemeriksaan Laboratorium --}}
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-heart-pulse-fill text-danger me-2"></i>Hasil Pemeriksaan Laboratorium
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pemeriksaan Lab</th>
                                <th>Hasil</th>
                                <th>Nilai Normal</th>
                                <th>Status Hasil</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($visit->labResults as $result)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $result->labTest->name }}</td>
                                    <td class="fw-bold text-primary">{{ $result->result_value }} {{ $result->labTest->unit }}</td>
                                    <td>{{ $result->labTest->normal_range }} {{ $result->labTest->unit }}</td>
                                    <td>
                                        @if($result->result_status === 'normal')
                                            <span class="badge bg-success">Normal</span>
                                        @elseif($result->result_status === 'abnormal')
                                            <span class="badge bg-warning text-dark">Abnormal</span>
                                        @elseif($result->result_status === 'critical')
                                            <span class="badge bg-danger">Kritis</span>
                                        @else
                                            <span class="badge bg-secondary">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $result->examiner->name ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada pemeriksaan laboratorium dalam kunjungan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Resep & Pembayaran --}}
        <div class="row g-4">
            {{-- Resep Obat --}}
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0 text-dark">Resep Masuk</h5>
                    </div>
                    <div class="card-body p-4">
                        @forelse($visit->prescriptions as $p)
                            <div class="p-3 bg-light rounded-4 mb-3 border border-light">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-dark">{{ $p->prescription_number }}</span>
                                    @php
                                        $pClass = match($p->status) {
                                            'pending' => 'bg-secondary',
                                            'processing' => 'bg-warning text-dark',
                                            'ready' => 'bg-info text-white',
                                            'dispensed' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $pClass }}">{{ $p->status }}</span>
                                </div>
                                <ul class="list-unstyled mb-0 small text-secondary">
                                    @foreach($p->items as $item)
                                        <li>• {{ $item->medicine->name }} x {{ $item->quantity }} <span class="text-muted">({{ $item->dosage_instructions }})</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-prescription fs-3 mb-2 d-block"></i>
                                Belum ada resep obat.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Transaksi Pembayaran --}}
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0 text-dark">Riwayat Pembayaran</h5>
                    </div>
                    <div class="card-body p-4">
                        @forelse($visit->payments as $pay)
                            <div class="p-3 bg-light rounded-4 mb-3 border border-light d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-dark">{{ $pay->payment_number }}</div>
                                    <small class="text-muted">{{ $pay->payment_date ? $pay->payment_date->translatedFormat('d M Y H:i') : '—' }}</small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-success">Rp {{ number_format($pay->total_amount, 0, ',', '.') }}</div>
                                    <span class="badge bg-secondary-subtle text-secondary">{{ $pay->payment_type }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-cash-stack fs-3 mb-2 d-block"></i>
                                Belum ada transaksi pembayaran.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Tindakan Fisioterapi --}}
<div class="modal fade" id="physioModal" tabindex="-1" aria-labelledby="physioModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="physioModalLabel">Tambah Tindakan Fisioterapi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('visits.add-physiotherapy', $visit->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="physiotherapy_service_id" class="form-label text-secondary fw-semibold">Pilih Layanan Fisioterapi</label>
                        <select class="form-select" name="physiotherapy_service_id" id="physiotherapy_service_id" required>
                            <option value="" disabled selected>— Pilih Layanan —</option>
                            @foreach($physiotherapyServices as $service)
                                <option value="{{ $service->id }}">{{ $service->name }} (Rp {{ number_format($service->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label text-secondary fw-semibold">Catatan / Keterangan Tindakan</label>
                        <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="Tulis instruksi atau catatan tindakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-3 px-4 fw-semibold">Simpan Tindakan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    // Action Update Status Kunjungan
    $('.update-status-btn').on('click', function() {
        var status = $(this).data('status');
        var statusLabel = $(this).text().trim();

        Swal.fire({
            title: 'Ubah Status Kunjungan?',
            text: "Kunjungan pasien akan dialihkan ke status \"" + statusLabel + "\".",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Ubah Status!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('visits.update-status', $visit->id) }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: status
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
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
