@extends('layouts.app')

@section('title', 'Detail Resep')
@section('header', 'Detail Resep Obat')

@section('actions')
<a href="{{ route('prescriptions.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
@php
    use App\Models\PrescriptionItem;

    // Pisahkan obat jadi dan kelompok racikan
    $regularItems  = $prescription->items->where('item_type', PrescriptionItem::TYPE_REGULAR)->values();
    $racikanGroups = $prescription->items->where('item_type', PrescriptionItem::TYPE_RACIKAN_GROUP)->values();

    // Semua item racikan_item yang relevan, diindeks per group
    $racikanItemsByGroup = $prescription->items
        ->where('item_type', PrescriptionItem::TYPE_RACIKAN_ITEM)
        ->groupBy('racikan_group_id');

    // Hitung grand total: subtotal obat jadi + subtotal masing-masing group racikan
    $grandTotal = $regularItems->sum('subtotal')
        + $racikanGroups->sum('subtotal');
@endphp

<div class="row g-4">
    {{-- Informasi Resep & Penyerahan --}}
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">Informasi Resep</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="mb-4">
                    <span class="text-muted d-block small">Nomor Resep</span>
                    <h4 class="fw-bold text-primary mb-0">{{ $prescription->prescription_number }}</h4>
                </div>

                <ul class="list-group list-group-flush small mb-3">
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Nama Pasien</span>
                        <span class="fw-semibold text-dark">{{ $prescription->patient->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">No. Rekam Medis</span>
                        <span class="fw-semibold text-dark">{{ $prescription->patient->medical_record_number }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Tanggal Resep</span>
                        <span class="fw-semibold text-dark">{{ $prescription->created_at->translatedFormat('d M Y H:i') }} WIB</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Status</span>
                        @php
                            $class = match ($prescription->status) {
                                'pending'    => 'bg-secondary',
                                'ready'      => 'bg-warning text-dark',
                                'processing' => 'bg-info text-white',
                                'dispensed'  => 'bg-success',
                                default      => 'bg-secondary',
                            };
                            $label = match ($prescription->status) {
                                'pending'    => 'Belum Diisi',
                                'ready'      => 'Tunggu Pembayaran',
                                'processing' => 'Siap Diserahkan',
                                'dispensed'  => 'Sudah Diserahkan',
                                default      => ucfirst($prescription->status),
                            };
                        @endphp
                        <span class="badge {{ $class }} rounded-pill px-2 py-1 fw-semibold">{{ $label }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Obat Jadi</span>
                        <span class="fw-semibold text-dark">{{ $regularItems->count() }} item</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent">
                        <span class="text-muted">Obat Racikan</span>
                        <span class="fw-semibold text-success">{{ $racikanGroups->count() }} kelompok</span>
                    </li>
                </ul>

                @if($prescription->status === 'pending')
                    <div class="p-3 bg-secondary-subtle rounded-4 border border-secondary-subtle mt-3 small text-center">
                        <h6 class="fw-bold text-secondary mb-1"><i class="bi bi-file-earmark-medical me-2"></i>Belum Diinput</h6>
                        <p class="mb-0 text-muted">Menunggu Kasir/Apoteker untuk menginput obat dan menghitung total harga.</p>
                    </div>
                @endif

                @if($prescription->status === 'ready')
                    <div class="p-3 bg-warning-subtle rounded-4 border border-warning-subtle mt-3 small text-center">
                        <h6 class="fw-bold text-warning mb-1"><i class="bi bi-hourglass-split me-2"></i>Menunggu Pembayaran</h6>
                        <p class="mb-0 text-muted">Rincian obat telah diinput. Silakan lakukan pembayaran di Kasir terlebih dahulu sebelum obat disiapkan.</p>
                    </div>
                @endif

                @if($prescription->status === 'processing')
                    <div class="p-3 bg-info-subtle rounded-4 border border-info-subtle mt-3 small text-center mb-3">
                        <h6 class="fw-bold text-info mb-1"><i class="bi bi-cash-coin me-2"></i>Sudah Dibayar (Lunas)</h6>
                        <p class="mb-0 text-muted">Pembayaran telah dikonfirmasi. Apoteker dapat menyiapkan obat lalu menyerahkannya ke pasien.</p>
                    </div>
                    <div class="d-grid">
                        <button type="button" class="btn btn-success rounded-3 fw-semibold py-2" id="dispense-now-btn">
                            <i class="bi bi-check-circle me-2"></i>Serahkan Obat (FIFO)
                        </button>
                    </div>
                @endif

                @if($prescription->status === 'dispensed')
                    <div class="p-3 bg-success-subtle rounded-4 border border-success-subtle mt-3 small">
                        <h6 class="fw-bold text-success mb-2"><i class="bi bi-check-circle-fill me-2"></i>Obat Telah Diserahkan</h6>
                        <p class="mb-1 text-secondary"><strong>Oleh:</strong> {{ $prescription->dispenser->name ?? 'Apoteker' }}</p>
                        <p class="mb-0 text-secondary"><strong>Waktu:</strong> {{ $prescription->dispensed_at->translatedFormat('d M Y H:i') }} WIB</p>
                    </div>
                @endif

                {{-- Grand Total --}}
                <div class="rounded-3 bg-primary-subtle border border-primary-subtle px-4 py-3 mt-4 text-center">
                    <div class="small text-primary fw-semibold mb-1">Total Harga Obat</div>
                    <div class="fw-black fs-4 text-primary">Rp {{ number_format($grandTotal, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Item Resep --}}
    <div class="col-12 col-lg-8">

        {{-- ══ Obat Jadi ══ --}}
        @if($regularItems->isNotEmpty())
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center gap-2">
                <span class="badge bg-primary rounded-pill px-3 py-2">Obat Jadi</span>
                <h5 class="fw-bold mb-0 text-dark">Daftar Obat Jadi</h5>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Obat</th>
                                <th>Batch Dispensed</th>
                                <th>Jumlah</th>
                                <th>Aturan Pakai</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($regularItems as $index => $item)
                            <tr>
                                <td class="text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->medicine->name }}</div>
                                    @if($item->notes)
                                        <small class="text-secondary">{{ $item->notes }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($item->batch)
                                        <span class="badge bg-light text-dark border border-secondary-subtle small">
                                            {{ $item->batch->batch_number }}
                                            <br><span class="text-muted">Exp: {{ $item->batch->expiry_date->translatedFormat('M Y') }}</span>
                                        </span>
                                    @else
                                        <span class="text-muted fst-italic">—</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $item->quantity }} {{ $item->medicine->unit }}</td>
                                <td><span class="badge bg-light text-dark border small">{{ $item->dosage_instructions }}</span></td>
                                <td class="text-end fw-bold text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            <tr class="table-light">
                                <td colspan="5" class="text-end fw-semibold text-secondary py-2">Subtotal Obat Jadi:</td>
                                <td class="text-end fw-bold text-primary py-2">Rp {{ number_format($regularItems->sum('subtotal'), 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- ══ Obat Racikan ══ --}}
        @if($racikanGroups->isNotEmpty())
            @foreach($racikanGroups as $gi => $group)
            @php
                $components = $racikanItemsByGroup->get($group->id, collect());
            @endphp
            <div class="card border-success-subtle border shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-success-subtle border-0 pt-3 px-4 pb-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-success px-3 py-2">
                            <i class="bi bi-capsule me-1"></i>Obat Racikan
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">{{ $group->racikan_name }}</h6>
                            <small class="text-muted">{{ $group->racikan_count }} kapsul &bull; {{ $group->dosage_instructions }}</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Total Racikan</div>
                        <div class="fw-bold text-success fs-6">Rp {{ number_format($group->subtotal, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="card-body p-4 pt-3">
                    @if($group->notes)
                        <div class="alert alert-light border small py-2 mb-3">
                            <i class="bi bi-info-circle me-1 text-muted"></i>{{ $group->notes }}
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Bahan Obat</th>
                                    <th>Total Bahan Digunakan</th>
                                    <th>Batch Dispensed</th>
                                    <th class="text-end">Harga Bahan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($components as $comp)
                                <tr>
                                    <td>
                                        <span class="fw-semibold text-dark">{{ $comp->medicine->name }}</span>
                                        <br><small class="text-muted">{{ $comp->medicine->unit }}</small>
                                    </td>
                                    <td class="fw-semibold">
                                        {{ $comp->quantity }} {{ $comp->medicine->unit }}
                                    </td>
                                    <td>
                                        @if($comp->batch)
                                            <span class="badge bg-light text-dark border border-secondary-subtle small">
                                                {{ $comp->batch->batch_number }}
                                                (Exp: {{ $comp->batch->expiry_date->translatedFormat('M Y') }})
                                            </span>
                                        @else
                                            <span class="text-muted fst-italic">—</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <span class="text-muted small">{{ $comp->quantity }} × Rp {{ number_format($comp->unit_price, 0, ',', '.') }}</span>
                                        <br><strong class="text-dark">= Rp {{ number_format($comp->subtotal, 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-success-subtle">
                                    <td colspan="3" class="text-end fw-semibold text-success py-2">Total Harga Racikan "{{ $group->racikan_name }}":</td>
                                    <td class="text-end fw-bold text-success py-2 fs-6">Rp {{ number_format($group->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        @endif

        @if($regularItems->isEmpty() && $racikanGroups->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-5 text-center text-muted">
                    <i class="bi bi-prescription2 fs-1 mb-3 d-block text-secondary"></i>
                    Belum ada item obat dalam resep ini.
                </div>
            </div>
        @endif

    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    $('#dispense-now-btn').on('click', function() {
        Swal.fire({
            title: 'Serahkan Obat Sekarang?',
            html: "Sistem akan memotong stok batch obat jadi dan semua bahan racikan secara otomatis menggunakan metode <strong>FIFO (First Expired First Out)</strong>.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Serahkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('prescriptions.dispense', $prescription->id) }}",
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success'
                            }).then(() => { location.reload(); });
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
