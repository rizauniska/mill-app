@extends('layouts.app')

@section('title', 'Input Hasil Lab')
@section('header', 'Input Hasil Laboratorium')

@section('actions')
<a href="{{ route('lab.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        {{-- Detail Pasien --}}
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-fill fs-3 text-primary"></i>
                        </div>
                    </div>
                    <div class="col">
                        <h5 class="fw-bold mb-1 text-dark">{{ $visit->patient->name }}</h5>
                        <p class="text-secondary mb-0 small">
                            No. RM: <strong>{{ $visit->patient->medical_record_number }}</strong> &bull; 
                            Gender: <strong>{{ $visit->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</strong> &bull; 
                            Umur: <strong>{{ $visit->patient->age }} tahun</strong>
                        </p>
                    </div>
                    <div class="col-auto text-end">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold small">
                            Status: Antrian Lab
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Input Hasil --}}
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Daftar Hasil Pemeriksaan</h5>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-3 fw-semibold" id="add-test-btn">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Pemeriksaan
                </button>
            </div>
            
            <form action="{{ route('lab.store', $visit->id) }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle" id="lab-tests-table">
                            <thead>
                                <tr class="text-secondary small fw-semibold border-bottom">
                                    <th style="width: 40%;">Jenis Pemeriksaan <span class="text-danger">*</span></th>
                                    <th style="width: 20%;">Nilai Hasil <span class="text-danger">*</span></th>
                                    <th style="width: 20%;">Status Hasil <span class="text-danger">*</span></th>
                                    <th>Keterangan / Catatan</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="lab-row border-bottom py-3">
                                    <td class="pe-3">
                                        <select class="form-select lab-select" name="results[0][lab_test_id]" required>
                                            <option value="" disabled selected>— Pilih Pemeriksaan —</option>
                                            @foreach($labTests as $test)
                                                <option value="{{ $test->id }}" data-unit="{{ $test->unit }}" data-normal="{{ $test->normal_range }}">{{ $test->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="mt-1 small text-muted lab-info" style="display: none;">
                                            Nilai Normal: <span class="normal-val"></span> &bull; Satuan: <span class="unit-val"></span>
                                        </div>
                                    </td>
                                    <td class="pe-3">
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="results[0][result_value]" placeholder="Nilai" required>
                                            <span class="input-group-text unit-addon bg-light">—</span>
                                        </div>
                                    </td>
                                    <td class="pe-3">
                                        <select class="form-select text-center" name="results[0][result_status]" required>
                                            <option value="normal" selected>Normal</option>
                                            <option value="abnormal">Abnormal</option>
                                            <option value="critical">Kritis</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="results[0][notes]" placeholder="Catatan tambahan">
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

                <div class="card-footer bg-light border-0 p-4 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary rounded-3">Reset</button>
                    <button type="submit" class="btn btn-success rounded-3 px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Simpan & Kirim ke Dokter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    let rowIndex = 1;

    // Handle Perubahan Dropdown Lab Test
    $(document).on('change', '.lab-select', function() {
        var $option = $(this).find('option:selected');
        var unit = $option.data('unit') || '—';
        var normal = $option.data('normal') || '—';
        var $row = $(this).closest('.lab-row');

        $row.find('.normal-val').text(normal);
        $row.find('.unit-val').text(unit);
        $row.find('.unit-addon').text(unit);
        $row.find('.lab-info').show();
    });

    // Tambah Baris Pemeriksaan Baru
    $('#add-test-btn').on('click', function() {
        var $tbody = $('#lab-tests-table tbody');
        var newRow = `
            <tr class="lab-row border-bottom py-3">
                <td class="pe-3">
                    <select class="form-select lab-select" name="results[${rowIndex}][lab_test_id]" required>
                        <option value="" disabled selected>— Pilih Pemeriksaan —</option>
                        @foreach($labTests as $test)
                            <option value="{{ $test->id }}" data-unit="{{ $test->unit }}" data-normal="{{ $test->normal_range }}">{{ $test->name }}</option>
                        @endforeach
                    </select>
                    <div class="mt-1 small text-muted lab-info" style="display: none;">
                        Nilai Normal: <span class="normal-val"></span> &bull; Satuan: <span class="unit-val"></span>
                    </div>
                </td>
                <td class="pe-3">
                    <div class="input-group">
                        <input type="text" class="form-control" name="results[${rowIndex}][result_value]" placeholder="Nilai" required>
                        <span class="input-group-text unit-addon bg-light">—</span>
                    </div>
                </td>
                <td class="pe-3">
                    <select class="form-select text-center" name="results[${rowIndex}][result_status]" required>
                        <option value="normal" selected>Normal</option>
                        <option value="abnormal">Abnormal</option>
                        <option value="critical">Kritis</option>
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control" name="results[${rowIndex}][notes]" placeholder="Catatan tambahan">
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

    // Hapus Baris Pemeriksaan
    $(document).on('click', '.remove-row-btn', function() {
        $(this).closest('.lab-row').remove();
        toggleRemoveButtons();
    });

    function toggleRemoveButtons() {
        var rowCount = $('#lab-tests-table tbody tr').length;
        if (rowCount > 1) {
            $('.remove-row-btn').show();
        } else {
            $('.remove-row-btn').hide();
        }
    }
});
</script>
@endpush
