<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan - {{ $otcSale->sale_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 10px;
            width: 80mm; /* Standard thermal printer width */
            background-color: #fff;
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
        .header {
            margin-bottom: 15px;
        }
        .clinic-name {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 3px 0;
        }
        .clinic-info {
            margin: 0;
            font-size: 10px;
        }
        .meta-info {
            margin-bottom: 10px;
            font-size: 11px;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .items-list {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        .items-list td {
            padding: 3px 0;
            vertical-align: top;
        }
        .payment-summary {
            width: 100%;
            font-size: 11px;
            margin-top: 5px;
        }
        .payment-summary td {
            padding: 2px 0;
        }
        .thanks-message {
            margin-top: 20px;
            font-size: 10px;
        }
        .no-print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            background-color: #198754;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-family: sans-serif;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        @media print {
            .no-print-btn {
                display: none;
            }
            body {
                padding: 0;
                margin: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <button class="no-print-btn" onclick="window.print()">Cetak Struk</button>

    <div class="text-center header">
        <h3 class="clinic-name">{{ \App\Models\Setting::getValue('clinic_name', 'Klinik Sehat Sentosa') }}</h3>
        <p class="clinic-info">{{ \App\Models\Setting::getValue('clinic_address', 'Jl. Kesehatan No. 1') }}</p>
        <p class="clinic-info">Telp: {{ \App\Models\Setting::getValue('clinic_phone', '021-12345678') }}</p>
    </div>

    <div class="divider"></div>

    <div class="meta-info">
        <div class="meta-row">
            <span>No. Trans:</span>
            <span class="bold">{{ $otcSale->sale_number }}</span>
        </div>
        <div class="meta-row">
            <span>Tanggal  :</span>
            <span>{{ $otcSale->sale_date->translatedFormat('d-m-Y H:i') }}</span>
        </div>
        <div class="meta-row">
            <span>Kasir    :</span>
            <span>{{ $otcSale->cashier->name }}</span>
        </div>
    </div>

    <div class="divider"></div>

    {{-- Daftar Belanja --}}
    <table class="items-list">
        <tbody>
            @foreach($otcSale->items as $item)
                <tr>
                    <td colspan="2">
                        {{ $item->medicine->name }}
                        @if($item->batch)
                            <br><span style="font-size: 9px; color: #555;">(Batch: {{ $item->batch->batch_number }})</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding-left: 10px; width: 60%;">
                        {{ $item->quantity }} {{ $item->medicine->unit }} x Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                    </td>
                    <td class="text-right bold" style="width: 40%;">
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    {{-- Ringkasan Pembayaran --}}
    <table class="payment-summary">
        <tr>
            <td>TOTAL BELANJA:</td>
            <td class="text-right bold">Rp{{ number_format($otcSale->total_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>METODE BAYAR:</td>
            <td class="text-right">{{ $otcSale->payment_method === 'cash' ? 'TUNAI' : 'TRANSFER' }}</td>
        </tr>
        <tr>
            <td>JUMLAH BAYAR:</td>
            <td class="text-right">Rp{{ number_format($otcSale->paid_amount, 0, ',', '.') }}</td>
        </tr>
        <tr class="bold">
            <td>KEMBALIAN   :</td>
            <td class="text-right">Rp{{ number_format($otcSale->change_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center thanks-message">
        <p style="margin: 0 0 5px 0;">Terima Kasih Atas Kunjungan Anda</p>
        <p style="margin: 0;">Semoga Lekas Sembuh</p>
    </div>
</body>
</html>
