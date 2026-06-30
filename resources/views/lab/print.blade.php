<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Laboratorium - {{ $visit->patient->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 40px;
            background-color: #fff;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .header-section {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .clinic-name {
            font-size: 24px;
            font-weight: 700;
            text-transform: uppercase;
            margin: 0 0 5px 0;
        }
        .clinic-info {
            font-size: 14px;
            margin: 0;
            color: #555;
        }
        .title {
            text-align: center;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 25px;
            letter-spacing: 0.5px;
        }
        .patient-info {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .patient-info td {
            padding: 5px 0;
            font-size: 14px;
        }
        .patient-info td.label {
            color: #666;
            width: 18%;
        }
        .patient-info td.value {
            font-weight: 600;
            width: 32%;
        }
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        .results-table th {
            border-bottom: 2px solid #333;
            padding: 10px;
            font-size: 13px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            color: #555;
        }
        .results-table td {
            border-bottom: 1px solid #ddd;
            padding: 12px 10px;
            font-size: 14px;
        }
        .results-table td.test-name {
            font-weight: 600;
        }
        .results-table td.value {
            font-weight: 700;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-normal {
            background-color: #e2f0d9;
            color: #385723;
        }
        .badge-abnormal {
            background-color: #fff2cc;
            color: #7f6000;
        }
        .badge-critical {
            background-color: #fce4d6;
            color: #c00000;
        }
        .footer-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .footer-col {
            text-align: center;
            width: 40%;
        }
        .signature-space {
            height: 80px;
        }
        .signer-name {
            font-weight: 600;
            text-decoration: underline;
        }
        .no-print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .no-print-btn:hover {
            background-color: #0b5ed7;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="no-print-btn" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Halaman</button>

    <div class="container">
        {{-- Kop Surat --}}
        <div class="header-section">
            <h1 class="clinic-name">{{ \App\Models\Setting::getValue('clinic_name', 'Klinik Sehat Sentosa') }}</h1>
            <p class="clinic-info">
                {{ \App\Models\Setting::getValue('clinic_address', 'Jl. Kesehatan No. 1') }} &bull; 
                Telp: {{ \App\Models\Setting::getValue('clinic_phone', '021-12345678') }}
            </p>
        </div>

        {{-- Judul Dokumen --}}
        <div class="title">Hasil Pemeriksaan Laboratorium</div>

        {{-- Data Pasien --}}
        <table class="patient-info">
            <tr>
                <td class="label">Nama Pasien</td>
                <td class="value">: {{ $visit->patient->name }}</td>
                <td class="label">No. Rekam Medis</td>
                <td class="value">: {{ $visit->patient->medical_record_number }}</td>
            </tr>
            <tr>
                <td class="label">Umur</td>
                <td class="value">: {{ $visit->patient->age }} Tahun</td>
                <td class="label">Tanggal Kunjungan</td>
                <td class="value">: {{ $visit->visit_date->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td class="value">: {{ $visit->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td class="label">Waktu Cetak</td>
                <td class="value">: {{ now()->translatedFormat('d M Y H:i') }} WIB</td>
            </tr>
        </table>

        {{-- Tabel Hasil --}}
        <table class="results-table">
            <thead>
                <tr>
                    <th>Pemeriksaan</th>
                    <th>Hasil</th>
                    <th>Satuan</th>
                    <th>Nilai Rujukan</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($visit->labResults as $result)
                    <tr>
                        <td class="test-name">{{ $result->labTest->name }}</td>
                        <td class="value">{{ $result->result_value }}</td>
                        <td>{{ $result->labTest->unit ?? '—' }}</td>
                        <td>{{ $result->labTest->normal_range ?? '—' }}</td>
                        <td>
                            @if($result->result_status === 'normal')
                                <span class="badge badge-normal">Normal</span>
                            @elseif($result->result_status === 'abnormal')
                                <span class="badge badge-abnormal">Abnormal</span>
                            @elseif($result->result_status === 'critical')
                                <span class="badge badge-critical">Kritis</span>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                        <td>{{ $result->notes ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Tanda Tangan --}}
        <div class="footer-section">
            <div class="footer-col">
                {{-- Kosong kiri --}}
            </div>
            <div class="footer-col">
                <p>Pemeriksa,</p>
                <div class="signature-space"></div>
                <p class="signer-name">{{ $visit->labResults->first()->examiner->name ?? 'Petugas Lab' }}</p>
                <p style="margin: 0; font-size: 12px; color: #666;">Laboratorium Klinik</p>
            </div>
        </div>
    </div>
</body>
</html>
