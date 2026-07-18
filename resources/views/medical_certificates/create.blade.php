@extends('layouts.app')

@section('title', 'Buat Surat Keterangan Berobat')
@section('header', 'Surat Keterangan Berobat')

@section('actions')
    <a href="{{ route('medical-certificates.index') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
@endsection

@push('css')
<style>
    /* =====================================================
       CREATE - SURAT KETERANGAN BEROBAT
       ===================================================== */

    /* ---------- Paper Preview (Tampilan A4 di layar) ---------- */
    .paper-preview-wrapper {
        overflow-x: auto;
    }

    #paperPreview {
        width: 794px;
        min-height: 1123px;
        background: #fff;
        border: 1px solid #d1d5db;
        box-shadow: 0 10px 32px rgba(15, 23, 42, .18);
        padding: 50px 80px;
        font-family: 'Times New Roman', Times, serif;
        font-size: 14px;
        line-height: 1.42;
        color: #000;
        margin: 0 auto;
        box-sizing: border-box;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }
</style>
@endpush

@section('content')
    <div class="row g-4">
        {{-- FORM PANEL --}}
        <div class="col-12 col-xl-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Data Surat</h6>
                    <small class="text-muted">Isi form di bawah, preview akan tampil otomatis.</small>
                </div>
                <form id="certForm" action="{{ route('medical-certificates.store') }}" method="POST">
                    @csrf
                    <div class="card-body px-4 pb-2">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Surat <small
                                    class="text-muted fw-normal">(otomatis)</small></label>
                            <input type="text" name="certificate_number" id="certificate_number"
                                class="form-control @error('certificate_number') is-invalid @enderror"
                                value="{{ old('certificate_number', $nextNumber) }}" required>
                            @error('certificate_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Surat <span class="text-danger">*</span></label>
                            <input type="text" name="certificate_date" id="certificate_date"
                                class="form-control datepicker @error('certificate_date') is-invalid @enderror"
                                value="{{ old('certificate_date', $date) }}" required>
                            @error('certificate_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-3">
                        <p class="fw-semibold text-primary border-bottom pb-2 mb-3"><i class="bi bi-person me-2"></i>Data
                            Pasien</p>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="patient_name" id="patient_name"
                                class="form-control @error('patient_name') is-invalid @enderror"
                                value="{{ old('patient_name', $patient?->name) }}" placeholder="Nama lengkap pasien"
                                required>
                            @error('patient_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label class="form-label fw-semibold">Umur (tahun)</label>
                                <input type="number" name="patient_age" id="patient_age" class="form-control"
                                    value="{{ old('patient_age', $patient?->age) }}" min="0" max="150"
                                    placeholder="Contoh: 35">
                            </div>
                            <div class="col">
                                <label class="form-label fw-semibold">Pekerjaan</label>
                                <input type="text" name="occupation" id="occupation" class="form-control"
                                    value="{{ old('occupation', $patient?->occupation) }}"
                                    placeholder="Contoh: Wiraswasta">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="address" id="address" class="form-control" rows="2" placeholder="Alamat domisili pasien">{{ old('address', $patient?->address) }}</textarea>
                        </div>

                        <hr class="my-3">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kalimat Keterangan <span
                                    class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                rows="5" placeholder="Contoh: Pasien tersebut berobat di Klinik pada tanggal ... dengan diagnosa ...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ditandatangani Oleh</label>
                            <input type="text" name="signed_by" id="signed_by" class="form-control"
                                value="{{ old('signed_by') }}" placeholder="Nama dokter / pejabat yang tanda tangan">
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 px-4 pb-4 d-flex gap-2">
                        <button type="button" class="btn btn-outline-danger flex-fill" onclick="resetForm()"><i
                                class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
                        <button type="submit" class="btn btn-primary flex-fill fw-semibold"><i
                                class="bi bi-save me-1"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- PREVIEW PANEL --}}
        <div class="col-12 col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body d-flex justify-content-between align-items-center px-4 py-3">
                    <div>
                        <h6 class="fw-bold mb-0">Preview Surat A4</h6>
                        <small class="text-muted">Klik tombol Print untuk mencetak / simpan PDF.</small>
                    </div>
                    <button onclick="printPreview()" class="btn btn-sm btn-success rounded-3">
                        <i class="bi bi-printer me-1"></i>Print / PDF
                    </button>
                </div>
            </div>

            <div class="paper-preview-wrapper">
                <div id="paperPreview">
                    @include('medical_certificates._letter_body', [
                        'preview' => true,
                        'clinicName' => $clinicName,
                        'clinicAddress' => $clinicAddress,
                        'clinicPhone' => $clinicPhone,
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        var namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober',
            'November', 'Desember'
        ];

        function formatTglIndonesia(isoDate) {
            if (!isoDate) return '-';
            var parts = isoDate.split('-');
            var d = new Date(parts[0], parts[1] - 1, parts[2]);
            return d.getDate() + ' ' + namaBulan[d.getMonth()] + ' ' + d.getFullYear();
        }

        function updatePreview() {
            document.getElementById('prev_nomor').textContent = 'Nomor: ' + (document.getElementById('certificate_number')
                .value || '-');
            document.getElementById('prev_nama').textContent = document.getElementById('patient_name').value || '-';
            var umur = document.getElementById('patient_age').value;
            document.getElementById('prev_umur').textContent = umur ? umur + ' tahun' : '-';
            document.getElementById('prev_pekerjaan').textContent = document.getElementById('occupation').value || '-';
            document.getElementById('prev_alamat').textContent = document.getElementById('address').value || '-';
            document.getElementById('prev_keterangan').textContent = document.getElementById('description').value || '-';
            var tgl = document.getElementById('certificate_date').value;
            document.getElementById('prev_tanggal').textContent =
                'Banjarmasin, ' + formatTglIndonesia(tgl);
            document.getElementById('prev_ttd').textContent = document.getElementById('signed_by').value ||
                '(…………………………..)';;
        }

        function printPreview() {
            updatePreview();
            var content = document.getElementById('paperPreview').innerHTML;
            var w = window.open('', '_blank');
            w.document.write('<html><head><title>Surat Keterangan Berobat</title>');
            w.document.write(
                '<style>@page{size:A4;margin:0}body{margin:0;font-family:"Times New Roman",Times,serif;font-size:14px;line-height:1.42;color:#000}.letter-paper{width:210mm;min-height:297mm;padding:18mm 17mm;box-sizing:border-box}.letterhead{position:relative;min-height:105px;padding-bottom:12px;border-bottom:4px double #000;margin-bottom:15px}.letterhead-text{text-align:center;padding:0 110px}.letterhead-text h1{margin:0 0 4px;font-size:28px;font-weight:800}.letterhead-text p{margin:2px 0;font-size:14px;font-family:Arial,sans-serif}.letter-title{text-align:center;margin:8px 0 24px}.letter-title h2{display:inline-block;margin:0;font-size:20px;font-weight:800;text-decoration:underline}.letter-title p{margin:8px 0 0;font-size:16px}.identity-table{margin:14px 0 22px 32px;border-collapse:collapse;width:calc(100% - 32px)}.identity-table td{padding:4px 8px;vertical-align:top}.identity-table td:first-child{width:130px}.identity-table td:nth-child(2){width:14px}.paragraph{text-align:justify;margin:0 0 18px;white-space:pre-wrap}.signature{width:280px;margin-left:auto;margin-top:36px;text-align:center}.signature p{margin:0 0 10px}.sig-space{height:76px}</style>'
            );
            w.document.write('</head><body><div class="letter-paper">' + content + '</div></body></html>');
            w.document.close();
            w.focus();
            setTimeout(function() {
                w.print();
            }, 400);
        }

        function resetForm() {
            document.getElementById('certForm').reset();
            // Restore date to default
            document.getElementById('certificate_date').value = '{{ $date }}';
            // Refetch next number
            fetch('/api/medical-certificates/next-number?date={{ $date }}')
                .then(function(r) {
                    return r.json();
                })
                .then(function(d) {
                    document.getElementById('certificate_number').value = d.number;
                    updatePreview();
                });
            updatePreview();
        }

        // Live preview on input
        ['certificate_number', 'certificate_date', 'patient_name', 'patient_age', 'occupation', 'address', 'description',
            'signed_by'
        ].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('input', updatePreview);
        });
        document.getElementById('certificate_date').addEventListener('change', function() {
            // Refresh certificate number when date changes
            fetch('/api/medical-certificates/next-number?date=' + this.value)
                .then(function(r) {
                    return r.json();
                })
                .then(function(d) {
                    // Only update if user hasn't manually edited
                    document.getElementById('certificate_number').value = d.number;
                    updatePreview();
                });
            updatePreview();
        });

        // Initial preview
        updatePreview();
    </script>
@endpush
