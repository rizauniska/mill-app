@extends('layouts.app')

@section('title', 'Detail Pasien')
@section('header', 'Detail Pasien')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary rounded-start-3 fw-semibold">
        <i class="bi bi-arrow-left me-2"></i>Daftar Pasien
    </a>
    <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-warning rounded-end-3 text-white fw-semibold">
        <i class="bi bi-pencil-square me-2"></i>Ubah Data
    </a>
</div>
@endsection

@section('content')
<div class="row g-4">
    <!-- Profil Pasien Card -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary-subtle text-primary d-inline-flex p-3 rounded-circle mb-3">
                        <i class="bi bi-person-fill fs-1"></i>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $patient->name }}</h4>
                    <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold" style="font-size: 0.9rem;">
                        {{ $patient->medical_record_number }}
                    </span>
                    @if($patient->old_medical_record_number)
                        <div class="mt-2 text-muted small">
                            RM Lama: <span class="fw-bold">{{ $patient->old_medical_record_number }}</span>
                        </div>
                    @endif
                </div>

                <hr class="text-muted">

                <div class="row g-3">
                    <div class="col-12">
                        <small class="text-muted d-block">Nomor NIK (KTP)</small>
                        <span class="fw-semibold text-dark">{{ $patient->nik ?? '-' }}</span>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Tanggal Lahir</small>
                        <span class="fw-semibold text-dark">{{ $patient->birth_date ? $patient->birth_date->format('d-m-Y') : '-' }}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Jenis Kelamin</small>
                        <span class="fw-semibold text-dark">{{ $patient->gender_label }}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Golongan Darah</small>
                        <span class="badge bg-danger rounded-pill px-2">{{ $patient->blood_type ?? 'TIDAK TAHU' }}</span>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Nomor HP / WhatsApp</small>
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $patient->phone) }}" target="_blank" class="fw-semibold text-success text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i>{{ $patient->phone }}
                        </a>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Pekerjaan</small>
                        <span class="fw-semibold text-dark">{{ $patient->occupation ?? '-' }}</span>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Alamat Lengkap</small>
                        <span class="fw-semibold text-dark fs-7">{{ $patient->address }}</span>
                    </div>
                    @if($patient->province || $patient->city)
                    <div class="col-6">
                        <small class="text-muted d-block">Provinsi</small>
                        <span class="fw-semibold text-dark">{{ $patient->province ?? '-' }}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Kabupaten / Kota</small>
                        <span class="fw-semibold text-dark">{{ $patient->city ?? '-' }}</span>
                    </div>
                    @endif
                    <div class="col-12">
                        <small class="text-muted d-block">Status Pembayaran Pendaftaran</small>
                        @if($patient->is_registered)
                            <span class="badge bg-success"><i class="bi bi-patch-check-fill me-1"></i>Sudah Bayar Reg</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Belum Bayar Reg (Rp 15.000)</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Klinis Pasien (Tabbed View) -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <ul class="nav nav-pills card-header-pills" id="historyTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold" id="visits-tab" data-bs-toggle="tab" data-bs-target="#visits-tab-pane" type="button" role="tab" aria-controls="visits-tab-pane" aria-selected="true">
                            <i class="bi bi-journal-medical me-2"></i>Kunjungan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="lab-tab" data-bs-toggle="tab" data-bs-target="#lab-tab-pane" type="button" role="tab" aria-controls="lab-tab-pane" aria-selected="false">
                            <i class="bi bi-heart-pulse me-2"></i>Lab
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="medicines-tab" data-bs-toggle="tab" data-bs-target="#medicines-tab-pane" type="button" role="tab" aria-controls="medicines-tab-pane" aria-selected="false">
                            <i class="bi bi-prescription me-2"></i>Resep Obat
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="physio-tab" data-bs-toggle="tab" data-bs-target="#physio-tab-pane" type="button" role="tab" aria-controls="physio-tab-pane" aria-selected="false">
                            <i class="bi bi-activity me-2"></i>Fisioterapi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments-tab-pane" type="button" role="tab" aria-controls="payments-tab-pane" aria-selected="false">
                            <i class="bi bi-cash-stack me-2"></i>Pembayaran
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-4">
                <div class="tab-content" id="historyTabContent">
                    
                    <!-- TAB 1: Kunjungan -->
                    <div class="tab-pane fade show active" id="visits-tab-pane" role="tabpanel" aria-labelledby="visits-tab" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Antrian</th>
                                        <th>Status</th>
                                        <th>Catatan Dokter</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($patient->visits->sortByDesc('visit_date') as $visit)
                                        <tr>
                                            <td class="fw-semibold">{{ $visit->visit_date->format('d-m-Y') }}</td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ $visit->visit_type == 'examination' ? 'Pemeriksaan' : 'Permintaan Obat' }}
                                                </span>
                                            </td>
                                            <td class="fw-bold">{{ $visit->queue_number ?? '-' }}</td>
                                            <td>
                                                <span class="badge bg-{{ 
                                                    $visit->status == 'completed' ? 'success' : 
                                                    ($visit->status == 'cancelled' ? 'danger' : 'warning') 
                                                }}">
                                                    {{ ucfirst($visit->status) }}
                                                </span>
                                            </td>
                                            <td class="fs-7 text-secondary">{{ $visit->doctor_notes ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat kunjungan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: Laboratorium -->
                    <div class="tab-pane fade" id="lab-tab-pane" role="tabpanel" aria-labelledby="lab-tab" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal Periksa</th>
                                        <th>Pemeriksaan</th>
                                        <th>Hasil</th>
                                        <th>Nilai Normal</th>
                                        <th>Status Hasil</th>
                                        <th>Masa Berlaku</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($patient->labResults->sortByDesc('examined_at') as $result)
                                        <tr>
                                            <td>{{ $result->examined_at ? $result->examined_at->format('d-m-Y H:i') : '-' }}</td>
                                            <td class="fw-semibold">{{ $result->labTest->name }}</td>
                                            <td class="fw-bold {{ $result->result_status != 'normal' ? 'text-danger' : 'text-success' }}">
                                                {{ $result->result_value }} {{ $result->labTest->unit }}
                                            </td>
                                            <td>{{ $result->labTest->normal_range }} {{ $result->labTest->unit }}</td>
                                            <td>
                                                <span class="badge bg-{{ $result->result_status == 'normal' ? 'success' : 'danger' }}">
                                                    {{ strtoupper($result->result_status ?? 'UNKNOWN') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($result->is_valid)
                                                    <span class="badge bg-success-subtle text-success">Aktif (&le; 30 Hari)</span>
                                                @else
                                                    <span class="badge bg-danger-subtle text-danger">Kadaluarsa</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat laboratorium.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: Resep Obat -->
                    <div class="tab-pane fade" id="medicines-tab-pane" role="tabpanel" aria-labelledby="medicines-tab" tabindex="0">
                        @forelse($patient->prescriptions->sortByDesc('created_at') as $prescription)
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold text-primary mb-0"><i class="bi bi-prescription2 me-2"></i>No. Resep: {{ $prescription->prescription_number }}</h6>
                                    <span class="badge bg-{{ $prescription->status == 'dispensed' ? 'success' : 'warning' }}">
                                        {{ $prescription->status == 'dispensed' ? 'Diserahkan' : 'Menunggu' }}
                                    </span>
                                </div>
                                <small class="text-muted d-block mb-3">Tanggal: {{ $prescription->created_at->format('d-m-Y H:i') }}</small>
                                
                                <table class="table table-sm table-borderless align-middle fs-7 mb-0">
                                    <thead>
                                        <tr class="table-light">
                                            <th>Nama Obat</th>
                                            <th>Jumlah</th>
                                            <th>Aturan Pakai</th>
                                            <th class="text-end">Harga</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($prescription->items as $item)
                                            <tr>
                                                <td class="fw-semibold">{{ $item->medicine->name }}</td>
                                                <td>{{ $item->quantity }} {{ $item->medicine->unit }}</td>
                                                <td>{{ $item->dosage_instructions ?? '-' }}</td>
                                                <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="border-top">
                                            <td colspan="3" class="fw-bold text-end">Total:</td>
                                            <td class="fw-bold text-end text-primary">Rp {{ number_format($prescription->total_amount, 0, ',', '.') }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @empty
                            <p class="text-center py-4 text-muted mb-0">Belum ada riwayat pembelian obat / resep.</p>
                        @endforelse
                    </div>

                    <!-- TAB 4: Fisioterapi -->
                    <div class="tab-pane fade" id="physio-tab-pane" role="tabpanel" aria-labelledby="physio-tab" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal Tindakan</th>
                                        <th>Tindakan</th>
                                        <th>Tarif</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($patient->physiotherapyRecords->sortByDesc('performed_at') as $record)
                                        <tr>
                                            <td>{{ $record->performed_at ? $record->performed_at->format('d-m-Y H:i') : '-' }}</td>
                                            <td class="fw-semibold">{{ $record->service->name }}</td>
                                            <td class="fw-bold">Rp {{ number_format($record->service->price, 0, ',', '.') }}</td>
                                            <td>{{ $record->notes ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat tindakan fisioterapi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 5: Pembayaran -->
                    <div class="tab-pane fade" id="payments-tab-pane" role="tabpanel" aria-labelledby="payments-tab" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Invoice</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Jenis Transaksi</th>
                                        <th>Total Pembayaran</th>
                                        <th>Metode</th>
                                        <th>Kasir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($patient->payments->sortByDesc('payment_date') as $payment)
                                        <tr>
                                            <td class="fw-bold text-success">{{ $payment->payment_number }}</td>
                                            <td>{{ $payment->payment_date ? $payment->payment_date->format('d-m-Y H:i') : '-' }}</td>
                                            <td>
                                                <span class="badge bg-info-subtle text-info-emphasis">
                                                    @if($payment->payment_type == 'registration') Pendaftaran
                                                    @elseif($payment->payment_type == 'laboratory') Laboratorium
                                                    @elseif($payment->payment_type == 'physiotherapy') Fisioterapi
                                                    @elseif($payment->payment_type == 'pharmacy') Apotek
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="fw-bold text-dark">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</td>
                                            <td><span class="badge bg-light text-dark border">{{ strtoupper($payment->payment_method) }}</span></td>
                                            <td class="text-secondary">{{ $payment->cashier->name }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat pembayaran.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
