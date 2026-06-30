@extends('layouts.app')

@section('title', 'Laporan & Ekspor')
@section('header', 'Laporan Sistem Informasi Klinik')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-graph-up-arrow text-info me-2"></i>Ekspor Laporan
                </h5>
                <small class="text-secondary">Pilih tipe laporan, rentang tanggal, dan format file yang diinginkan.</small>
            </div>
            
            <form action="{{ route('reports.export') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    {{-- Tipe Laporan --}}
                    <div class="mb-3">
                        <label for="report_type" class="form-label text-secondary fw-semibold">Tipe Laporan</label>
                        <select class="form-select" name="report_type" id="report_type" required>
                            <option value="" disabled selected>— Pilih Tipe Laporan —</option>
                            <option value="patients">Laporan Kunjungan Pasien</option>
                            <option value="income_registration">Laporan Pendapatan Kasir Pendaftaran</option>
                            <option value="income_laboratory">Laporan Pendapatan Pemeriksaan Lab</option>
                            <option value="income_physiotherapy">Laporan Pendapatan Fisioterapi</option>
                            <option value="income_pharmacy">Laporan Pendapatan Apotek / Resep</option>
                            <option value="low_stock">Laporan Stok Obat Menipis</option>
                            <option value="expiring_medicine">Laporan Obat Mendekati Kedaluwarsa</option>
                        </select>
                    </div>

                    {{-- Rentang Tanggal --}}
                    <div class="row g-3 mb-4" id="date-range-container">
                        <div class="col-6">
                            <label for="start_date" class="form-label text-secondary fw-semibold">Tanggal Mulai</label>
                            <input type="date" class="form-control" name="start_date" id="start_date" value="{{ $startDate }}">
                        </div>
                        <div class="col-6">
                            <label for="end_date" class="form-label text-secondary fw-semibold">Tanggal Selesai</label>
                            <input type="date" class="form-control" name="end_date" id="end_date" value="{{ $endDate }}">
                        </div>
                    </div>

                    {{-- Format Ekspor --}}
                    <div class="mb-2">
                        <label class="form-label text-secondary fw-semibold d-block">Format Ekspor File</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="format" id="format-pdf" value="pdf" checked autocomplete="off">
                            <label class="btn btn-outline-danger fw-semibold rounded-start-3" for="format-pdf">
                                <i class="bi bi-file-earmark-pdf-fill me-2"></i>Format PDF
                            </label>

                            <input type="radio" class="btn-check" name="format" id="format-excel" value="excel" autocomplete="off">
                            <label class="btn btn-outline-success fw-semibold rounded-end-3" for="format-excel">
                                <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i>Format Excel
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light border-0 p-4 d-grid">
                    <button type="submit" class="btn btn-primary rounded-3 fw-semibold py-2.5 fs-5">
                        <i class="bi bi-cloud-arrow-down-fill me-2"></i>Unduh Laporan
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
    // Sembunyikan/tampilkan filter tanggal jika laporan stock/expiring dipilih
    $('#report_type').on('change', function() {
        var val = $(this).val();
        if (val === 'low_stock' || val === 'expiring_medicine') {
            $('#date-range-container').slideUp();
            $('#start_date, #end_date').prop('required', false);
        } else {
            $('#date-range-container').slideDown();
            $('#start_date, #end_date').prop('required', true);
        }
    });
});
</script>
@endpush
