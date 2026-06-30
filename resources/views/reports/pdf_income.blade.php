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
        .text-right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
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
                <th style="width: 100px;">No. Invoice</th>
                <th style="width: 110px;">Tanggal Bayar</th>
                <th style="width: 80px;">No. RM</th>
                <th>Nama Pasien</th>
                <th style="width: 70px;" class="text-center">Metode</th>
                <th style="width: 100px;" class="text-right">Total Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @php $totalIncome = 0; @endphp
            @forelse($payments as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="bold">{{ $p->payment_number }}</td>
                    <td>{{ $p->payment_date->format('d-m-Y H:i') }}</td>
                    <td>{{ $p->patient ? $p->patient->medical_record_number : '—' }}</td>
                    <td>{{ $p->patient ? $p->patient->name : 'OTC / Penjualan Bebas' }}</td>
                    <td class="text-center">{{ strtoupper($p->payment_method) }}</td>
                    <td class="text-right bold">Rp {{ number_format($p->total_amount, 0, ',', '.') }}</td>
                </tr>
                @php $totalIncome += $p->total_amount; @endphp
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px;">Tidak ada data pendapatan untuk periode ini.</td>
                </tr>
            @endforelse
            @if($payments->isNotEmpty())
                <tr style="background-color: #f9f9f9;">
                    <td colspan="6" class="text-right bold" style="padding: 10px;">TOTAL PENDAPATAN :</td>
                    <td class="text-right bold text-primary" style="padding: 10px; font-size: 12px; color: #0d6efd;">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
