<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.3;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 5px 0;
        }
        .clinic-info {
            margin: 0;
            font-size: 11px;
            color: #555;
        }
        .report-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background-color: #f2f2f2;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        td {
            border: 1px solid #ddd;
            padding: 6px 8px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="clinic-name">{{ \App\Models\Setting::getValue('clinic_name', 'Klinik Sehat Sentosa') }}</h1>
        <p class="clinic-info">
            {{ \App\Models\Setting::getValue('clinic_address', 'Jl. Kesehatan No. 1') }} &bull; 
            Telp: {{ \App\Models\Setting::getValue('clinic_phone', '021-12345678') }}
        </p>
    </div>

    <div class="report-title">{{ $title }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;" class="text-center">No</th>
                <th style="width: 100px;">Kode Obat</th>
                <th>Nama Obat</th>
                <th style="width: 100px;">Nomor Batch</th>
                <th style="width: 100px;">Tgl Kedaluwarsa</th>
                <th style="width: 80px;" class="text-center">Sisa Hari</th>
                <th style="width: 80px;" class="text-center">Jumlah Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($batches as $index => $b)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $b->medicine->code }}</strong></td>
                    <td>{{ $b->medicine->name }}</td>
                    <td>{{ $b->batch_number }}</td>
                    <td>{{ $b->expiry_date->format('d-m-Y') }}</td>
                    <td class="text-center text-danger font-weight-bold" style="color: #c00000; font-weight: bold;">
                        {{ $b->days_until_expiry }} Hari
                    </td>
                    <td class="text-center">{{ $b->current_quantity }} {{ $b->medicine->unit }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px;">Tidak ada obat mendekati kedaluwarsa dalam {{ $days }} hari ke depan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
