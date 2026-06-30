@extends('layouts.app')

@section('title', 'Penjualan Bebas')
@section('header', 'Penjualan Obat Bebas (OTC)')

@section('actions')
<a href="{{ route('otc-sales.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
<form action="{{ route('otc-sales.store') }}" method="POST" id="checkout-form">
    @csrf
    <div class="row g-4">
        {{-- Item Penjualan --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Daftar Belanja Obat</h5>
                        <small class="text-secondary">Pilih obat dan tentukan jumlah pembelian.</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-3 fw-semibold" id="add-item-btn">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Obat
                    </button>
                </div>
                
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle" id="checkout-table">
                            <thead>
                                <tr class="text-secondary small fw-semibold border-bottom">
                                    <th style="width: 45%;">Nama Obat <span class="text-danger">*</span></th>
                                    <th style="width: 15%;">Harga</th>
                                    <th style="width: 15%;">Jumlah <span class="text-danger">*</span></th>
                                    <th style="width: 20%;">Subtotal</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="item-row border-bottom py-3">
                                    <td class="pe-3">
                                        <select class="form-select medicine-select" name="items[0][medicine_id]" required>
                                            <option value="" disabled selected>— Pilih Obat —</option>
                                            @foreach($medicines as $med)
                                                <option value="{{ $med->id }}" data-price="{{ $med->selling_price }}" data-unit="{{ $med->unit }}" data-stock="{{ $med->total_stock }}">
                                                    {{ $med->name }} (Rp {{ number_format($med->selling_price, 0, ',', '.') }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-1 small text-muted stock-info" style="display: none;">
                                            Stok: <span class="stock-val"></span> <span class="unit-val"></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="price-val">Rp 0</span>
                                    </td>
                                    <td class="pe-3">
                                        <div class="input-group">
                                            <input type="number" class="form-control qty-input" name="items[0][quantity]" min="1" value="1" required>
                                            <span class="input-group-text unit-addon bg-light">—</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="subtotal-val fw-bold text-dark">Rp 0</span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-link text-danger remove-row-btn" style="display: none;">
                                            <i class="bi bi-trash fs-5"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pembayaran & Ringkasan --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-dark">Total Tagihan</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-secondary fs-5">Total Bayar:</span>
                        <h3 class="fw-black text-primary mb-0" id="total-text">Rp 0</h3>
                    </div>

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
                        <label for="notes" class="form-label text-secondary fw-semibold">Catatan Transaksi (Opsional)</label>
                        <textarea class="form-control" name="notes" id="notes" rows="2" placeholder="Catatan tambahan..."></textarea>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success rounded-3 fw-semibold py-2.5 fs-5">
                            <i class="bi bi-cart-check-fill me-2"></i>Selesaikan Transaksi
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
    let rowIndex = 1;

    // Handle Perubahan Dropdown Obat
    $(document).on('change', '.medicine-select', function() {
        var $option = $(this).find('option:selected');
        var unit = $option.data('unit') || '—';
        var stock = $option.data('stock') || 0;
        var price = $option.data('price') || 0;
        var $row = $(this).closest('.item-row');

        $row.find('.stock-val').text(stock);
        $row.find('.unit-val').text(unit);
        $row.find('.unit-addon').text(unit);
        $row.find('.stock-info').show();

        $row.find('.price-val').text('Rp ' + formatRupiah(price));
        calculateRowSubtotal($row);
    });

    // Handle Perubahan Qty
    $(document).on('input', '.qty-input', function() {
        var $row = $(this).closest('.item-row');
        calculateRowSubtotal($row);
    });

    // Tambah Baris Obat Baru
    $('#add-item-btn').on('click', function() {
        var $tbody = $('#checkout-table tbody');
        var newRow = `
            <tr class="item-row border-bottom py-3">
                <td class="pe-3">
                    <select class="form-select medicine-select" name="items[${rowIndex}][medicine_id]" required>
                        <option value="" disabled selected>— Pilih Obat —</option>
                        @foreach($medicines as $med)
                            <option value="{{ $med->id }}" data-price="{{ $med->selling_price }}" data-unit="{{ $med->unit }}" data-stock="{{ $med->total_stock }}">
                                {{ $med->name }} (Rp {{ number_format($med->selling_price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    <div class="mt-1 small text-muted stock-info" style="display: none;">
                        Stok: <span class="stock-val"></span> <span class="unit-val"></span>
                    </div>
                </td>
                <td>
                    <span class="price-val">Rp 0</span>
                </td>
                <td class="pe-3">
                    <div class="input-group">
                        <input type="number" class="form-control qty-input" name="items[${rowIndex}][quantity]" min="1" value="1" required>
                        <span class="input-group-text unit-addon bg-light">—</span>
                    </div>
                </td>
                <td>
                    <span class="subtotal-val fw-bold text-dark">Rp 0</span>
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-link text-danger remove-row-btn">
                        <i class="bi bi-trash fs-5"></i>
                    </button>
                </td>
            </tr>
        `;
        $tbody.append(newRow);
        rowIndex++;
        toggleRemoveButtons();
    });

    // Hapus Baris Obat
    $(document).on('click', '.remove-row-btn', function() {
        $(this).closest('.item-row').remove();
        calculateGrandTotal();
        toggleRemoveButtons();
    });

    // Hitung Kembalian
    $('#paid_amount').on('input', function() {
        calculateChange();
    });

    // Form Submit Confirmation
    $('#checkout-form').on('submit', function(e) {
        var total = getGrandTotal();
        var paid = parseFloat($('#paid_amount').val()) || 0;

        if (paid < total) {
            e.preventDefault();
            Swal.fire('Uang Kurang!', 'Jumlah uang dibayarkan kurang dari total tagihan.', 'error');
        }
    });

    function calculateRowSubtotal($row) {
        var $option = $row.find('.medicine-select option:selected');
        var price = parseFloat($option.data('price')) || 0;
        var qty = parseInt($row.find('.qty-input').val()) || 0;
        var subtotal = price * qty;

        $row.find('.subtotal-val').text('Rp ' + formatRupiah(subtotal)).data('subtotal', subtotal);
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        var grandTotal = 0;
        $('.subtotal-val').each(function() {
            var val = parseFloat($(this).data('subtotal')) || 0;
            grandTotal += val;
        });

        $('#total-text').text('Rp ' + formatRupiah(grandTotal)).data('total', grandTotal);
        calculateChange();
    }

    function getGrandTotal() {
        return parseFloat($('#total-text').data('total')) || 0;
    }

    function calculateChange() {
        var total = getGrandTotal();
        var paid = parseFloat($('#paid_amount').val()) || 0;
        var change = Math.max(0, paid - total);

        $('#change-text').text('Rp ' + formatRupiah(change));
    }

    function toggleRemoveButtons() {
        var rowCount = $('#checkout-table tbody tr').length;
        if (rowCount > 1) {
            $('.remove-row-btn').show();
        } else {
            $('.remove-row-btn').hide();
        }
    }

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(number);
    }
});
</script>
@endpush
