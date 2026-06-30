@extends('layouts.app')

@section('title', 'Input Reservasi Baru')
@section('header', 'Input Reservasi Baru')

@section('actions')
<a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-whatsapp me-2 text-success"></i>Form Reservasi via WA
                </h5>
                <small class="text-muted">Catat reservasi pasien yang masuk via WhatsApp atau telepon.</small>
            </div>

            <form action="{{ route('reservations.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-3">
                        {{-- Cari Pasien Terdaftar --}}
                        <div class="col-12">
                            <label class="form-label text-secondary fw-semibold">Cari Pasien Terdaftar (Opsional)</label>
                            <input type="text" class="form-control" id="patient-search" placeholder="Ketik nama, No. RM, atau No. Telepon pasien..." autocomplete="off">
                            <input type="hidden" name="patient_id" id="patient_id" value="{{ old('patient_id') }}">
                            <div id="patient-results" class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050; display: none; max-height: 250px; overflow-y: auto;"></div>
                            <div id="selected-patient" class="mt-2" style="display: none;">
                                <div class="alert alert-success py-2 px-3 d-flex align-items-center justify-content-between mb-0">
                                    <span><i class="bi bi-person-check-fill me-2"></i><strong id="selected-patient-text"></strong></span>
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="clear-patient"><i class="bi bi-x-lg"></i></button>
                                </div>
                            </div>
                            <small class="text-muted">Jika pasien belum terdaftar, kosongkan saja. Pasien baru akan otomatis dibuat saat check-in.</small>
                        </div>

                        {{-- Nama Pasien --}}
                        <div class="col-12 col-md-6">
                            <label for="patient_name" class="form-label text-secondary fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('patient_name') is-invalid @enderror" id="patient_name" name="patient_name" value="{{ old('patient_name') }}" placeholder="Nama lengkap pasien" required>
                            @error('patient_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Nomor Telepon --}}
                        <div class="col-12 col-md-6">
                            <label for="phone" class="form-label text-secondary fw-semibold">No. Telepon / WA <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Tanggal Kunjungan --}}
                        <div class="col-12 col-md-6">
                            <label for="visit_date" class="form-label text-secondary fw-semibold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('visit_date') is-invalid @enderror" id="visit_date" name="visit_date" value="{{ old('visit_date', today()->toDateString()) }}" min="{{ today()->toDateString() }}" required>
                            @error('visit_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Catatan --}}
                        <div class="col-12">
                            <label for="notes" class="form-label text-secondary fw-semibold">Catatan / Keluhan (Opsional)</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Tulis keluhan atau catatan dari pasien via WA">{{ old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light border-0 p-4 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary rounded-3">Reset</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Simpan Reservasi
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
    let searchTimeout;

    // Autocomplete pencarian pasien
    $('#patient-search').on('input', function() {
        clearTimeout(searchTimeout);
        var q = $(this).val();

        if (q.length < 2) {
            $('#patient-results').hide().empty();
            return;
        }

        searchTimeout = setTimeout(function() {
            $.getJSON("{{ route('reservations.search-patient') }}", { q: q }, function(data) {
                var $results = $('#patient-results').empty();
                if (data.length === 0) {
                    $results.append('<div class="list-group-item text-muted fst-italic">Pasien tidak ditemukan</div>');
                } else {
                    data.forEach(function(p) {
                        $results.append(
                            '<a href="#" class="list-group-item list-group-item-action patient-option" ' +
                            'data-id="' + p.id + '" data-name="' + p.name + '" data-phone="' + (p.phone || '') + '" data-rm="' + p.medical_record_number + '">' +
                            '<strong>' + p.medical_record_number + '</strong> — ' + p.name +
                            (p.phone ? ' <span class="text-muted">(' + p.phone + ')</span>' : '') +
                            '</a>'
                        );
                    });
                }
                $results.show();
            });
        }, 300);
    });

    // Pilih pasien dari hasil pencarian
    $(document).on('click', '.patient-option', function(e) {
        e.preventDefault();
        var id   = $(this).data('id');
        var name = $(this).data('name');
        var phone = $(this).data('phone');
        var rm   = $(this).data('rm');

        $('#patient_id').val(id);
        $('#patient_name').val(name);
        $('#phone').val(phone);
        $('#selected-patient-text').text(rm + ' — ' + name);
        $('#selected-patient').show();
        $('#patient-results').hide().empty();
        $('#patient-search').val('');
    });

    // Hapus pilihan pasien
    $('#clear-patient').on('click', function() {
        $('#patient_id').val('');
        $('#selected-patient').hide();
        $('#selected-patient-text').text('');
    });

    // Sembunyikan hasil pencarian saat klik di luar
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#patient-search, #patient-results').length) {
            $('#patient-results').hide();
        }
    });
});
</script>
@endpush
