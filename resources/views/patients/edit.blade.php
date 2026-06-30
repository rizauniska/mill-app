@extends('layouts.app')

@section('title', 'Ubah Data Pasien')
@section('header', 'Ubah Data Pasien')

@section('actions')
<a href="{{ route('patients.show', $patient->id) }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
</a>
@endsection

@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<style>
.choices__inner { border-radius: 8px !important; border-color: #dee2e6 !important; padding: 6px 10px !important; min-height: 40px !important; }
.choices.is-focused .choices__inner { border-color: #0d6efd !important; box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25) !important; }
.choices__list--dropdown { border-radius: 8px !important; border-color: #dee2e6 !important; box-shadow: 0 4px 16px rgba(0,0,0,.12) !important; }
.choices__item--selectable.is-highlighted { background-color: #0d6efd !important; }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-person-fill-add me-2 text-primary"></i>Form Ubah Data Pasien: {{ $patient->medical_record_number }}</h5>
                <small class="text-muted">Isilah data di bawah ini secara lengkap. Nomor rekam medis format KLM-XXXXXX akan dibuat otomatis.</small>
            </div>

            <form action="{{ route('patients.update', $patient->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:8px;">
                            <h6 class="fw-bold"><i class="bi bi-exclamation-octagon-fill me-2"></i>Validasi Gagal:</h6>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <p class="fw-semibold text-primary border-bottom pb-2 mb-3"><i class="bi bi-person-badge me-2"></i>Identitas Pasien</p>
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="nik" class="form-label text-secondary fw-semibold">NIK (Nomor Induk Kependudukan)</label>
                            <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik" value="{{ old('nik', $patient->nik) }}" placeholder="16 digit NIK sesuai KTP" maxlength="16">
                            @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="old_medical_record_number" class="form-label text-secondary fw-semibold">Nomor RM Lama / Manual (Opsional)</label>
                            <input type="text" class="form-control @error('old_medical_record_number') is-invalid @enderror" id="old_medical_record_number" name="old_medical_record_number" value="{{ old('old_medical_record_number', $patient->old_medical_record_number) }}" placeholder="Tulis jika pasien membawa kartu lama">
                            @error('old_medical_record_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="name" class="form-label text-secondary fw-semibold">Nama Lengkap Pasien <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $patient->name) }}" placeholder="Tulis nama lengkap pasien tanpa singkatan" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="birth_date" class="form-label text-secondary fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date', $patient->birth_date) }}" placeholder="Pilih tanggal" required>
                            @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="gender" class="form-label text-secondary fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                <option value="" disabled selected>Pilih jenis kelamin</option>
                                <option value="L" {{ old('gender', $patient->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender', $patient->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="blood_type" class="form-label text-secondary fw-semibold">Golongan Darah</label>
                            <select class="form-select @error('blood_type') is-invalid @enderror" id="blood_type" name="blood_type">
                                <option value="TIDAK_TAHU" {{ old('blood_type', $patient->blood_type) == 'TIDAK_TAHU' ? 'selected' : '' }}>Tidak Tahu / Belum Cek</option>
                                <option value="A"  {{ old('blood_type', $patient->blood_type) == 'A'  ? 'selected' : '' }}>A</option>
                                <option value="B"  {{ old('blood_type', $patient->blood_type) == 'B'  ? 'selected' : '' }}>B</option>
                                <option value="AB" {{ old('blood_type', $patient->blood_type) == 'AB' ? 'selected' : '' }}>AB</option>
                                <option value="O"  {{ old('blood_type', $patient->blood_type) == 'O'  ? 'selected' : '' }}>O</option>
                            </select>
                            @error('blood_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="phone" class="form-label text-secondary fw-semibold">Nomor HP (WhatsApp Aktif) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $patient->phone) }}" placeholder="Contoh: 08123456789" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="occupation" class="form-label text-secondary fw-semibold">Pekerjaan</label>
                            <input type="text" class="form-control @error('occupation') is-invalid @enderror" id="occupation" name="occupation" value="{{ old('occupation', $patient->occupation) }}" placeholder="Contoh: Karyawan Swasta, IRT">
                            @error('occupation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <p class="fw-semibold text-primary border-bottom pb-2 mb-3"><i class="bi bi-geo-alt me-2"></i>Alamat Domisili</p>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="province_select" class="form-label text-secondary fw-semibold">Provinsi</label>
                            <select id="province_select" name="province" class="form-select @error('province') is-invalid @enderror">
                                <option value="">— Pilih Provinsi —</option>
                            </select>
                            @error('province')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="city_select" class="form-label text-secondary fw-semibold">Kabupaten / Kota</label>
                            <select id="city_select" name="city" class="form-select @error('city') is-invalid @enderror">
                                <option value="">— Pilih Kabupaten/Kota —</option>
                            </select>
                            @error('city')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label text-secondary fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Tulis alamat rumah lengkap beserta RT/RW, Dusun, Desa, Kecamatan" required>{{ old('address', $patient->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light border-0 p-4 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-warning rounded-3 px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>
$(document).ready(function () {
    var provinceChoices = new Choices('#province_select', {
        searchEnabled: true,
        searchPlaceholderValue: 'Cari provinsi...',
        itemSelectText: '',
        noResultsText: 'Tidak ditemukan',
        noChoicesText: 'Tidak ada data',
        loadingText: 'Memuat...',
        allowHTML: false
    });

    var cityChoices = new Choices('#city_select', {
        searchEnabled: true,
        searchPlaceholderValue: 'Cari kabupaten/kota...',
        itemSelectText: '',
        noResultsText: 'Tidak ditemukan',
        noChoicesText: 'Pilih provinsi terlebih dahulu',
        loadingText: 'Memuat...',
        allowHTML: false
    });
    cityChoices.disable(); // nonaktifkan sampai provinsi dipilih

    var savedProvince = '{{ old('province', $patient->province) }}';
    var savedCity     = '{{ old('city', $patient->city) }}';
    var provinceIdMap = {};

    fetch('/api/wilayah/provinces')
        .then(function(r) { return r.json(); })
        .then(function(provinces) {
            var choices = provinces.map(function(p) {
                provinceIdMap[p.id] = p.id;
                provinceIdMap[p.name] = p.id;
                return { value: p.name, label: p.name, customProperties: { id: p.id } };
            });
            provinceChoices.setChoices(choices, 'value', 'label', true);
            if (savedProvince) {
                provinceChoices.setChoiceByValue(savedProvince);
                var pid = provinceIdMap[savedProvince];
                if (pid) loadCities(pid, savedCity);
            }
        })
        .catch(function() { console.warn('Gagal memuat data provinsi.'); });

    document.getElementById('province_select').addEventListener('change', function() {
        var pid = provinceIdMap[this.value];
        if (pid) loadCities(pid, null);
    });

    function loadCities(provinceId, defaultCity) {
        cityChoices.clearChoices();
        cityChoices.setChoices([{value:'',label:'Memuat...',disabled:true}], 'value', 'label', true);
        cityChoices.enable(); // aktifkan via Choices.js API

        fetch('/api/wilayah/regencies/' + provinceId)
            .then(function(r) { return r.json(); })
            .then(function(cities) {
                cityChoices.clearChoices();
                cityChoices.setChoices([{value:'',label:'— Pilih Kabupaten/Kota —',selected:true}], 'value', 'label', false);
                var cityList = cities.map(function(c) { return {value:c.name, label:c.name}; });
                cityChoices.setChoices(cityList, 'value', 'label', false);
                if (defaultCity) cityChoices.setChoiceByValue(defaultCity);
            })
            .catch(function() {
                cityChoices.clearChoices();
                cityChoices.setChoices([{value:'',label:'Gagal memuat data',disabled:true}], 'value', 'label', true);
            });
    }
});
</script>
@endpush
