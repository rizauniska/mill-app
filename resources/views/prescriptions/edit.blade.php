@extends('layouts.app')

@section('title', 'Isi Resep Obat')
@section('header', 'Input Detail Resep Obat')

@section('actions')
<a href="{{ route('prescriptions.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
@php
    $medicinesJson = $medicines->map(fn($m) => [
        'id'            => $m->id,
        'name'          => $m->name,
        'unit'          => $m->unit,
        'selling_price' => (float) $m->selling_price,
        'total_stock'   => (int) ($m->total_stock ?? 0),
        'type'          => $m->type,
    ])->values();
@endphp

<div class="row justify-content-center">
    <div class="col-12 col-xl-11">

        {{-- Identitas Pasien & Catatan Medis --}}
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12 col-md-6 border-end">
                        <h6 class="text-secondary fw-semibold small mb-2 text-uppercase">Identitas Pasien</h6>
                        <h5 class="fw-bold mb-1 text-dark">{{ $prescription->patient->name }}</h5>
                        <p class="text-secondary mb-0 small">
                            No. RM: <strong>{{ $prescription->patient->medical_record_number }}</strong> &bull;
                            Gender: <strong>{{ $prescription->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</strong> &bull;
                            Umur: <strong>{{ $prescription->patient->age }} tahun</strong>
                        </p>
                    </div>
                    <div class="col-12 col-md-6 ps-md-4">
                        <h6 class="text-secondary fw-semibold small mb-2 text-uppercase">Catatan Medis Kunjungan</h6>
                        <p class="mb-1 small"><strong>Keluhan:</strong> {{ $prescription->visit->complaint ?? '—' }}</p>
                        <p class="mb-0 small"><strong>Diagnosis:</strong> {{ $prescription->visit->diagnosis ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panduan Obat Racikan --}}
        <div class="alert alert-info border-0 rounded-4 shadow-sm mb-4 d-flex gap-3">
            <i class="bi bi-info-circle-fill fs-4 text-info flex-shrink-0 mt-1"></i>
            <div class="small">
                <strong class="d-block mb-1">Cara Input Obat Racikan:</strong>
                Masukkan <strong>total bahan yang digunakan</strong> untuk seluruh racikan (bukan per kapsul).
                Contoh: <em>Paracetamol 500mg 10 tablet + Tramadol 10 tablet → dibuat 15 kapsul, 3×sehari 1 kapsul.</em>
                Stok akan dipotong sesuai total bahan yang diinput. Jumlah kapsul hanya untuk label.
            </div>
        </div>

        {{-- Error Validation --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan input:</h6>
                <ul class="mb-0 small ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('prescriptions.update', $prescription->id) }}" method="POST" id="prescription-form">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Daftar Obat Resep</h5>
                            <small class="text-secondary">Tambahkan obat jadi atau kelompok obat racikan.</small>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="button" class="btn btn-outline-primary rounded-3 fw-semibold" id="add-regular-btn">
                                <i class="bi bi-plus-lg me-1"></i>Tambah Obat Jadi
                            </button>
                            <button type="button" class="btn btn-success rounded-3 fw-semibold" id="add-racikan-btn">
                                <i class="bi bi-capsule me-1"></i>Tambah Obat Racikan
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div id="items-container">
                        {{-- Baris obat jadi default --}}
                        <div class="item-block regular-block mb-3" data-index="0">
                            <div class="card border rounded-3 bg-white shadow-none">
                                <div class="card-header bg-primary-subtle border-0 px-3 py-2 d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-capsule-pill text-primary"></i>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Obat Jadi</span>
                                        <small class="text-muted fw-semibold">Item #<span class="row-label">1</span></small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-link text-danger remove-item-btn p-0" style="display:none;" title="Hapus">
                                        <i class="bi bi-trash fs-5"></i>
                                    </button>
                                </div>
                                <div class="card-body p-3">
                                    <input type="hidden" name="items[0][type]" value="regular">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-12 col-md-4">
                                            <label class="form-label small text-secondary fw-semibold mb-1">Nama Obat <span class="text-danger">*</span></label>
                                            <select class="form-select regular-medicine-select" name="items[0][medicine_id]" required>
                                                <option value="" disabled selected>— Pilih Obat —</option>
                                                @foreach($medicines as $med)
                                                    <option value="{{ $med->id }}" data-price="{{ $med->selling_price }}" data-unit="{{ $med->unit }}" data-stock="{{ $med->total_stock ?? 0 }}">
                                                        {{ $med->name }} ({{ $med->unit }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="mt-1 small stock-info text-muted" style="display:none;">
                                                Stok tersedia: <span class="stock-val fw-semibold text-dark"></span> <span class="unit-val"></span>
                                                &nbsp;|&nbsp; Harga: <span class="price-val fw-semibold text-primary"></span>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="form-label small text-secondary fw-semibold mb-1">Jumlah <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" class="form-control regular-qty" name="items[0][quantity]" min="1" placeholder="Qty" required>
                                                <span class="input-group-text unit-addon bg-light text-muted">—</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <label class="form-label small text-secondary fw-semibold mb-1">Aturan Pakai <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="items[0][dosage_instructions]" placeholder="3×1 sehari, setelah makan" required>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <label class="form-label small text-secondary fw-semibold mb-1">Keterangan</label>
                                            <input type="text" class="form-control" name="items[0][notes]" placeholder="Keterangan tambahan">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Grand Total --}}
                    <div class="rounded-3 border bg-light px-4 py-3 mt-3 d-flex justify-content-between align-items-center">
                        <span class="text-secondary fw-semibold">Estimasi Total Biaya Obat:</span>
                        <span class="fs-5 fw-bold text-primary" id="grand-total-display">Rp 0</span>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 p-4 pt-0 d-flex justify-content-end gap-2">
                    <a href="{{ route('prescriptions.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Simpan Resep & Siapkan Obat
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ═══ TEMPLATE: Obat Jadi ═══ --}}
<template id="tpl-regular">
    <div class="item-block regular-block mb-3" data-index="__IDX__">
        <div class="card border rounded-3 bg-white shadow-none">
            <div class="card-header bg-primary-subtle border-0 px-3 py-2 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-capsule-pill text-primary"></i>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Obat Jadi</span>
                    <small class="text-muted fw-semibold">Item #<span class="row-label">__LABEL__</span></small>
                </div>
                <button type="button" class="btn btn-sm btn-link text-danger remove-item-btn p-0" title="Hapus">
                    <i class="bi bi-trash fs-5"></i>
                </button>
            </div>
            <div class="card-body p-3">
                <input type="hidden" name="items[__IDX__][type]" value="regular">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label small text-secondary fw-semibold mb-1">Nama Obat <span class="text-danger">*</span></label>
                        <select class="form-select regular-medicine-select" name="items[__IDX__][medicine_id]" required>
                            <option value="" disabled selected>— Pilih Obat —</option>
                            __MEDICINE_OPTIONS__
                        </select>
                        <div class="mt-1 small stock-info text-muted" style="display:none;">
                            Stok tersedia: <span class="stock-val fw-semibold text-dark"></span> <span class="unit-val"></span>
                            &nbsp;|&nbsp; Harga: <span class="price-val fw-semibold text-primary"></span>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small text-secondary fw-semibold mb-1">Jumlah <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control regular-qty" name="items[__IDX__][quantity]" min="1" placeholder="Qty" required>
                            <span class="input-group-text unit-addon bg-light text-muted">—</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small text-secondary fw-semibold mb-1">Aturan Pakai <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="items[__IDX__][dosage_instructions]" placeholder="3×1 sehari, setelah makan" required>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small text-secondary fw-semibold mb-1">Keterangan</label>
                        <input type="text" class="form-control" name="items[__IDX__][notes]" placeholder="Keterangan tambahan">
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

{{-- ═══ TEMPLATE: Kelompok Obat Racikan ═══ --}}
<template id="tpl-racikan">
    <div class="item-block racikan-block mb-3" data-index="__IDX__">
        <div class="card border border-success-subtle rounded-3 bg-white shadow-none">

            {{-- Header --}}
            <div class="card-header bg-success-subtle border-0 px-3 py-3">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap flex-grow-1">
                        <i class="bi bi-capsule text-success fs-5"></i>
                        <span class="badge bg-success text-white">Obat Racikan</span>
                        <input type="text"
                               class="form-control form-control-sm racikan-name-input"
                               name="items[__IDX__][racikan_name]"
                               placeholder="Nama racikan (misal: Racikan Nyeri Sendi)"
                               style="max-width:280px;" required>
                    </div>
                    <button type="button" class="btn btn-sm btn-link text-danger remove-item-btn p-0 flex-shrink-0" title="Hapus Racikan">
                        <i class="bi bi-trash fs-5"></i>
                    </button>
                </div>
            </div>

            <div class="card-body p-3">
                <input type="hidden" name="items[__IDX__][type]" value="racikan">

                {{-- Jumlah kapsul + aturan pakai --}}
                <div class="row g-3 mb-3 align-items-end">
                    <div class="col-6 col-md-3">
                        <label class="form-label small text-secondary fw-semibold mb-1">
                            Dibuat <span class="text-danger">*</span>
                            <span class="text-muted fw-normal">(jumlah kapsul)</span>
                        </label>
                        <div class="input-group">
                            <input type="number"
                                   class="form-control racikan-count-input"
                                   name="items[__IDX__][racikan_count]"
                                   min="1" placeholder="15" required>
                            <span class="input-group-text bg-success-subtle text-success fw-semibold small">kapsul</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small text-secondary fw-semibold mb-1">Aturan Pakai <span class="text-danger">*</span></label>
                        <input type="text" class="form-control"
                               name="items[__IDX__][dosage_instructions]"
                               placeholder="3×1 sehari, sesudah makan" required>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small text-secondary fw-semibold mb-1">Keterangan</label>
                        <input type="text" class="form-control"
                               name="items[__IDX__][notes]"
                               placeholder="Keterangan tambahan">
                    </div>
                    <div class="col-12 col-md-2">
                        <div class="rounded-3 bg-light border px-3 py-2 text-center h-100 d-flex flex-column justify-content-center">
                            <div class="text-muted small">Total Biaya Bahan</div>
                            <div class="fw-bold text-success racikan-total-display fs-6 mt-1">Rp 0</div>
                        </div>
                    </div>
                </div>

                {{-- Tabel bahan-bahan --}}
                <div class="rounded-3 border overflow-hidden mb-2">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-success" style="--bs-table-bg: #e8f5e9;">
                            <tr class="text-secondary small">
                                <th style="width:38%">Bahan Obat <span class="text-danger">*</span></th>
                                <th style="width:22%">
                                    Total Qty Bahan <span class="text-danger">*</span>
                                    <div class="text-muted fw-normal" style="font-size:0.7rem;">(seluruh racikan)</div>
                                </th>
                                <th style="width:18%">Stok Tersedia</th>
                                <th style="width:17%">Harga Bahan</th>
                                <th style="width:5%"></th>
                            </tr>
                        </thead>
                        <tbody class="racikan-components-body">
                            {{-- Diisi via JS --}}
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-sm btn-outline-success rounded-3 add-component-btn">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Bahan
                </button>

                <div class="alert alert-success-subtle border border-success-subtle rounded-3 mt-2 py-2 px-3 small text-success" style="background:#f0fff4;">
                    <i class="bi bi-lightbulb me-1"></i>
                    <strong>Tips:</strong> Masukkan total keseluruhan bahan yang digunakan, bukan per kapsul.
                    Misal: Paracetamol 500mg 10 tab + Tramadol 10 tab → digerus → dimasukkan ke <span class="racikan-count-label fw-bold">?</span> kapsul.
                </div>
            </div>
        </div>
    </div>
</template>

{{-- ═══ TEMPLATE: Baris Komponen Bahan ═══ --}}
<template id="tpl-component">
    <tr class="component-row">
        <td class="pe-2">
            <select class="form-select form-select-sm component-medicine-select"
                    name="items[__PIDX__][components][__CIDX__][medicine_id]" required>
                <option value="" disabled selected>— Pilih Bahan —</option>
                __MEDICINE_OPTIONS__
            </select>
        </td>
        <td class="pe-2">
            <div class="input-group input-group-sm">
                <input type="number"
                       class="form-control component-qty-input"
                       name="items[__PIDX__][components][__CIDX__][quantity]"
                       min="1" step="1" placeholder="10" required>
                <span class="input-group-text comp-unit-addon bg-light text-muted" style="min-width:46px;">—</span>
            </div>
        </td>
        <td>
            <span class="comp-stock-display text-muted small">—</span>
        </td>
        <td>
            <span class="comp-price-display text-muted small">—</span>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-link text-danger remove-component-btn p-0">
                <i class="bi bi-x-circle fs-5"></i>
            </button>
        </td>
    </tr>
</template>

@endsection

@push('js')
<script>
$(document).ready(function() {

    // ────────────────────────────────────────
    // Data obat dari server
    // ────────────────────────────────────────
    const medicines = @json($medicinesJson);
    const medicineMap = {};
    medicines.forEach(m => { medicineMap[m.id] = m; });

    function buildMedOptions() {
        return medicines.map(m =>
            `<option value="${m.id}" data-price="${m.selling_price}" data-unit="${m.unit}" data-stock="${m.total_stock}">${m.name} (${m.unit})</option>`
        ).join('');
    }
    const MED_OPTIONS = buildMedOptions();

    function rupiah(n) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
    }

    let itemIndex = 1;
    let itemLabel = 2;

    // ────────────────────────────────────────
    // Tambah Obat Jadi
    // ────────────────────────────────────────
    $('#add-regular-btn').on('click', function () {
        const idx   = itemIndex++;
        const label = itemLabel++;
        const html  = $('#tpl-regular').html()
            .replace(/__IDX__/g, idx)
            .replace(/__LABEL__/g, label)
            .replace(/__MEDICINE_OPTIONS__/g, MED_OPTIONS);
        $('#items-container').append(html);
        syncRemoveButtons();
        calcGrandTotal();
    });

    // ────────────────────────────────────────
    // Tambah Kelompok Racikan
    // ────────────────────────────────────────
    $('#add-racikan-btn').on('click', function () {
        const idx  = itemIndex++;
        const html = $('#tpl-racikan').html()
            .replace(/__IDX__/g, idx)
            .replace(/__MEDICINE_OPTIONS__/g, MED_OPTIONS);
        const $block = $(html);
        $('#items-container').append($block);
        // langsung tambah 1 baris komponen
        addComponent($block, idx);
        syncRemoveButtons();
        calcGrandTotal();
    });

    // ────────────────────────────────────────
    // Tambah baris komponen bahan racikan
    // ────────────────────────────────────────
    $(document).on('click', '.add-component-btn', function () {
        const $block = $(this).closest('.racikan-block');
        addComponent($block, $block.data('index'));
    });

    function addComponent($block, parentIdx) {
        const $tbody  = $block.find('.racikan-components-body');
        const compIdx = $tbody.find('.component-row').length;
        const html    = $('#tpl-component').html()
            .replace(/__PIDX__/g, parentIdx)
            .replace(/__CIDX__/g, compIdx)
            .replace(/__MEDICINE_OPTIONS__/g, MED_OPTIONS);
        $tbody.append(html);
    }

    // ────────────────────────────────────────
    // Hapus item (obat jadi / racikan)
    // ────────────────────────────────────────
    $(document).on('click', '.remove-item-btn', function () {
        $(this).closest('.item-block').remove();
        syncRemoveButtons();
        calcGrandTotal();
    });

    // ────────────────────────────────────────
    // Hapus baris komponen bahan
    // ────────────────────────────────────────
    $(document).on('click', '.remove-component-btn', function () {
        const $row   = $(this).closest('.component-row');
        const $block = $row.closest('.racikan-block');
        $row.remove();
        reindexComponents($block);
        calcRacikanTotal($block);
        calcGrandTotal();
    });

    // ────────────────────────────────────────
    // Reindex nama field komponen setelah hapus
    // ────────────────────────────────────────
    function reindexComponents($block) {
        const pidx = $block.data('index');
        $block.find('.component-row').each(function (ci) {
            $(this).find('[name]').each(function () {
                const newName = $(this).attr('name')
                    .replace(/items\[\d+\]\[components\]\[\d+\]/, `items[${pidx}][components][${ci}]`);
                $(this).attr('name', newName);
            });
        });
    }

    // ────────────────────────────────────────
    // Obat jadi: pilih obat → tampil info stok
    // ────────────────────────────────────────
    $(document).on('change', '.regular-medicine-select', function () {
        const $opt  = $(this).find('option:selected');
        const med   = medicineMap[$opt.val()];
        const $card = $(this).closest('.regular-block');
        if (med) {
            $card.find('.stock-val').text(med.total_stock);
            $card.find('.unit-val').text(med.unit);
            $card.find('.price-val').text(rupiah(med.selling_price) + ' / ' + med.unit);
            $card.find('.unit-addon').text(med.unit);
            $card.find('.stock-info').show();
        }
        calcGrandTotal();
    });

    $(document).on('input', '.regular-qty', function () {
        calcGrandTotal();
    });

    // ────────────────────────────────────────
    // Bahan racikan: pilih obat → tampil stok
    // ────────────────────────────────────────
    $(document).on('change', '.component-medicine-select', function () {
        const med  = medicineMap[$(this).val()];
        const $row = $(this).closest('.component-row');
        if (med) {
            $row.find('.comp-unit-addon').text(med.unit);
            $row.find('.comp-stock-display').html(
                `<span class="${med.total_stock < 10 ? 'text-danger fw-bold' : 'text-success fw-semibold'}">${med.total_stock}</span> <span class="text-muted">${med.unit}</span>`
            );
        }
        const $block = $(this).closest('.racikan-block');
        calcRacikanTotal($block);
        calcGrandTotal();
    });

    $(document).on('input', '.component-qty-input', function () {
        const $block = $(this).closest('.racikan-block');
        updateCompPriceDisplay($(this).closest('.component-row'));
        calcRacikanTotal($block);
        calcGrandTotal();
    });

    // Update tampilan harga bahan saat qty berubah
    function updateCompPriceDisplay($row) {
        const medId = $row.find('.component-medicine-select').val();
        const qty   = parseFloat($row.find('.component-qty-input').val()) || 0;
        const med   = medicineMap[medId];
        if (med && qty > 0) {
            const harga = med.selling_price * qty;
            $row.find('.comp-price-display').html(
                `<span class="text-muted">${qty} × ${rupiah(med.selling_price)}</span><br><strong class="text-dark">${rupiah(harga)}</strong>`
            );
        } else {
            $row.find('.comp-price-display').text('—');
        }
    }

    // ────────────────────────────────────────
    // Update label jumlah kapsul di tips
    // ────────────────────────────────────────
    $(document).on('input', '.racikan-count-input', function () {
        const val    = $(this).val() || '?';
        const $block = $(this).closest('.racikan-block');
        $block.find('.racikan-count-label').text(val);
        calcRacikanTotal($block);
        calcGrandTotal();
    });

    // ────────────────────────────────────────
    // Hitung total biaya bahan satu racikan
    // Total = Σ(harga_bahan × total_qty_bahan)
    // ────────────────────────────────────────
    function calcRacikanTotal($block) {
        let total = 0;
        $block.find('.component-row').each(function () {
            const medId = $(this).find('.component-medicine-select').val();
            const qty   = parseFloat($(this).find('.component-qty-input').val()) || 0;
            const med   = medicineMap[medId];
            if (med && qty > 0) {
                total += med.selling_price * qty;
            }
        });
        $block.find('.racikan-total-display').text(rupiah(total));
    }

    // ────────────────────────────────────────
    // Hitung Grand Total seluruh resep
    // ────────────────────────────────────────
    function calcGrandTotal() {
        let grand = 0;

        // Obat jadi
        $('.regular-block').each(function () {
            const medId = $(this).find('.regular-medicine-select').val();
            const qty   = parseFloat($(this).find('.regular-qty').val()) || 0;
            const med   = medicineMap[medId];
            if (med && qty > 0) grand += med.selling_price * qty;
        });

        // Racikan
        $('.racikan-block').each(function () {
            let totalBahan = 0;
            $(this).find('.component-row').each(function () {
                const medId = $(this).find('.component-medicine-select').val();
                const qty   = parseFloat($(this).find('.component-qty-input').val()) || 0;
                const med   = medicineMap[medId];
                if (med && qty > 0) totalBahan += med.selling_price * qty;
            });
            grand += totalBahan;
        });

        $('#grand-total-display').text(rupiah(grand));
    }

    // ────────────────────────────────────────
    // Tampil/sembunyikan tombol hapus item
    // ────────────────────────────────────────
    function syncRemoveButtons() {
        const count = $('#items-container .item-block').length;
        if (count <= 1) {
            $('#items-container .item-block:first .remove-item-btn').hide();
        } else {
            $('#items-container .item-block .remove-item-btn').show();
        }
        // Renumber label obat jadi
        let n = 0;
        $('.regular-block').each(function () { $(this).find('.row-label').text(++n); });
    }

    // Init
    syncRemoveButtons();
    calcGrandTotal();
});
</script>
@endpush
