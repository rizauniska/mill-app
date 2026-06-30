@extends('layouts.app')

@section('title', 'Proses Pembayaran')
@section('header', 'Pembayaran Registrasi & Tindakan')

@section('actions')
<a href="{{ route('payments.registration') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
<form action="{{ route('payments.registration.pay.store', $visit->id) }}" method="POST" id="payment-form">
    @csrf
    <div class="row g-4">
        {{-- Rincian Tagihan --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-dark">Rincian Tagihan Pasien</h5>
                </div>
                <div class="card-body p-4">
                    <div class="p-3 bg-light rounded-4 mb-4 small">
                        <div class="row">
                            <div class="col-6">
                                <span class="text-secondary d-block">Nama Pasien:</span>
                                <strong class="text-dark fs-6">{{ $visit->patient->name }}</strong>
                            </div>
                            <div class="col-6 text-end">
                                <span class="text-secondary d-block">No. Rekam Medis:</span>
                                <strong class="text-dark fs-6">{{ $visit->patient->medical_record_number }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Deskripsi Layanan / Tindakan</th>
                                    <th style="width: 100px;">Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th class="text-end" style="width: 150px;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $index => $item)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold text-dark">{{ $item['description'] }}</span>
                                            <input type="hidden" name="items[{{ $index }}][type]" value="{{ $item['type'] }}">
                                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item['id'] }}">
                                            <input type="hidden" name="items[{{ $index }}][description]" value="{{ $item['description'] }}">
                                            <input type="hidden" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] }}">
                                            <input type="hidden" name="items[{{ $index }}][unit_price]" value="{{ $item['unit_price'] }}">
                                            <input type="hidden" name="items[{{ $index }}][subtotal]" value="{{ $item['subtotal'] }}">
                                        </td>
                                        <td>{{ $item['quantity'] }}</td>
                                        <td>Rp {{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                                        <td class="text-end fw-bold text-dark">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                                <tr class="table-light border-top">
                                    <td colspan="3" class="text-end fw-bold py-3 fs-6">Total Tagihan:</td>
                                    <td class="text-end fw-black text-primary py-3 fs-5">
                                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Pembayaran --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-dark">Pembayaran</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="mb-3">
                        <label for="payment_method" class="form-label text-secondary fw-semibold">Metode Pembayaran</label>
                        <select class="form-select" name="payment_method" id="payment_method" required>
                            <option value="cash" selected>Tunai (Cash)</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="paid_amount" class="form-label text-secondary fw-semibold">Jumlah Uang Diterima</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" class="form-control" name="paid_amount" id="paid_amount" min="0" placeholder="0" required>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-4 border border-light d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted small">Uang Kembalian:</span>
                        <h4 class="fw-bold text-success mb-0" id="change-text">Rp 0</h4>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label text-secondary fw-semibold">Catatan Pembayaran (Opsional)</label>
                        <textarea class="form-control" name="notes" id="notes" rows="2" placeholder="Catatan transaksi..."></textarea>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success rounded-3 fw-semibold py-2.5 fs-5">
                            <i class="bi bi-cash-coin me-2"></i>Simpan Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('js')
<script>
$(document).ready(function() {
    var totalAmount = {{ $totalAmount }};

    $('#paid_amount').on('input', function() {
        var paid = parseFloat($(this).val()) || 0;
        var change = Math.max(0, paid - totalAmount);
        $('#change-text').text('Rp ' + formatRupiah(change));
    });

    $('#payment-form').on('submit', function(e) {
        var paid = parseFloat($('#paid_amount').val()) || 0;
        if (paid < totalAmount) {
            e.preventDefault();
            Swal.fire('Uang Kurang!', 'Jumlah uang dibayarkan kurang dari total tagihan.', 'error');
        }
    });

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(number);
    }
});
</script>
@endpush
