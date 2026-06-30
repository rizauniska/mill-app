@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <!-- Card Pasien Hari Ini -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card stats-card bg-white h-100 border-start border-primary border-4 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 bg-primary-subtle text-primary p-3 rounded-3 me-3">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">Pasien Hari Ini</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $patientsTodayCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Pendapatan Pendaftaran & Fisioterapi -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card stats-card bg-white h-100 border-start border-success border-4 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 bg-success-subtle text-success p-3 rounded-3 me-3">
                    <i class="bi bi-cash-coin fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">Pendaftaran & Fisio</h6>
                    <h3 class="fw-bold mb-0 text-dark">Rp {{ number_format($revenueRegistration + $revenuePhysiotherapy, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Pendapatan Laboratorium -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card stats-card bg-white h-100 border-start border-warning border-4 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 bg-warning-subtle text-warning p-3 rounded-3 me-3">
                    <i class="bi bi-activity fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">Laboratorium</h6>
                    <h3 class="fw-bold mb-0 text-dark">Rp {{ number_format($revenueLab, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Pendapatan Apotek -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card stats-card bg-white h-100 border-start border-danger border-4 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 bg-danger-subtle text-danger p-3 rounded-3 me-3">
                    <i class="bi bi-capsule fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">Apotek (Obat)</h6>
                    <h3 class="fw-bold mb-0 text-dark">Rp {{ number_format($revenuePharmacy, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Grafik Kunjungan -->
    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Tren Kunjungan Pasien</h5>
                <small class="text-muted">Jumlah kunjungan dalam 7 hari terakhir</small>
            </div>
            <div class="card-body px-4 pb-4">
                <canvas id="visitsChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Ringkasan Info Stok -->
    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-info-circle me-2 text-info"></i>Status Stok & Expired</h5>
            </div>
            <div class="card-body px-4">
                <div class="d-flex align-items-center mb-3 p-3 bg-danger-subtle rounded-3 text-danger">
                    <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Stok Obat Menipis</h6>
                        <small>{{ $lowStockMedicines->count() }} item obat butuh penambahan stok.</small>
                    </div>
                </div>

                <div class="d-flex align-items-center p-3 bg-warning-subtle rounded-3 text-warning-emphasis">
                    <i class="bi bi-clock-history fs-3 me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Obat Mendekati Expired</h6>
                        <small>{{ $expiringBatches->count() }} batch obat expired dalam waktu dekat.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Tabel Stok Menipis -->
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-danger mb-0"><i class="bi bi-capsule-solid me-2"></i>Stok Obat Menipis (Stok &le; Min)</h6>
                    <span class="badge bg-danger rounded-pill">{{ $lowStockMedicines->count() }}</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kode</th>
                                <th>Nama Obat</th>
                                <th>Stok Saat Ini</th>
                                <th class="pe-4">Batas Min</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockMedicines->take(5) as $medicine)
                                <tr>
                                    <td class="ps-4 fw-medium text-secondary">{{ $medicine->code }}</td>
                                    <td>{{ $medicine->name }}</td>
                                    <td><span class="text-danger fw-bold">{{ $medicine->total_stock }}</span> {{ $medicine->unit }}</td>
                                    <td class="pe-4">{{ $medicine->minimum_stock }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Semua stok obat aman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Obat Expired -->
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-warning mb-0"><i class="bi bi-calendar-event me-2"></i>Obat Mendekati Expired (&le; {{ \App\Models\Setting::getValue('expiry_warning_days', 90) }} hari)</h6>
                    <span class="badge bg-warning text-dark rounded-pill">{{ $expiringBatches->count() }}</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nama Obat</th>
                                <th>Batch No</th>
                                <th>Tanggal Expired</th>
                                <th class="pe-4">Sisa Hari</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expiringBatches->take(5) as $batch)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $batch->medicine->name }}</td>
                                    <td><code class="text-secondary">{{ $batch->batch_number }}</code></td>
                                    <td>{{ $batch->expiry_date->format('d-m-Y') }}</td>
                                    <td class="pe-4">
                                        <span class="badge bg-warning text-dark">{{ $batch->days_until_expiry }} Hari Lagi</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Tidak ada obat yang mendekati expired.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('visitsChart').getContext('2d');
    
    // Create gradient
    const gradient = ctx.createLinearGradient(0, 0, 0, 250);
    gradient.addColorStop(0, 'rgba(13, 110, 253, 0.3)');
    gradient.addColorStop(1, 'rgba(13, 110, 253, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                label: 'Jumlah Pasien',
                data: {!! json_encode($chartData['visits']) !!},
                backgroundColor: gradient,
                borderColor: '#0d6efd',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#0d6efd',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
@endsection
