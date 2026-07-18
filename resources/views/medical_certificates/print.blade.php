<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $medicalCertificate->certificate_number }} - Surat Keterangan Berobat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        /* =====================================================
           PRINT - SURAT KETERANGAN BEROBAT
           Halaman cetak / ekspor PDF
           ===================================================== */

        * {
            box-sizing: border-box;
        }

        /* ---------- Base ---------- */
        body {
            margin: 0;
            background: #f3f4f6;
            font-family: 'Times New Roman', Times, serif;
        }

        /* ---------- Paper (tampilan di layar) ---------- */
        .paper {
            width: 794px;
            min-height: 1123px;
            background: #fff;
            border: 1px solid #d1d5db;
            box-shadow: 0 10px 32px rgba(15, 23, 42, .18);
            padding: 50px 62px;
            font-size: 14px;
            line-height: 1.42;
            color: #000;
            margin: 20px auto;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .paper-body {
            /* Beri jarak dari action bar yang fixed di atas */
            margin-top: 56px;
        }

        /* ---------- Action Bar (tidak ikut tercetak) ---------- */
        .no-print-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: #1e40af;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .no-print-bar .bar-actions {
            display: flex;
            gap: 10px;
        }

        .no-print-bar button {
            background: #fff;
            color: #1e40af;
            border: 0;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        .no-print-bar .btn-close-window {
            background: #fca5a5;
            color: #7f1d1d;
        }

        /* ---------- Kop Surat / Letterhead ---------- */
        .letterhead {
            position: relative;
            min-height: 105px;
            padding-bottom: 12px;
            border-bottom: 4px double #000;
            margin-bottom: 15px;
        }

        .letterhead-logo {
            position: absolute;
            left: 0;
            top: 0;
            height: 105px;
            display: flex;
            align-items: center;
        }

        .letterhead-logo img {
            height: 100px;
            width: auto;
            object-fit: contain;
        }

        .letterhead-text {
            text-align: center;
            padding: 0 110px;
        }

        .letterhead-text h1 {
            margin: 0 0 4px;
            font-size: 30px;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
            text-transform: none;
            color: #0f172a;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .letterhead-text p {
            margin: 2px 0;
            font-size: 13px;
            font-family: 'Outfit', sans-serif;
            font-weight: 400;
            color: #000;
        }

        /* ---------- Judul Surat ---------- */
        .letter-title {
            text-align: center;
            margin: 8px 0 24px;
        }

        .letter-title h2 {
            display: inline-block;
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            text-decoration: underline;
        }

        .letter-title p {
            margin: 8px 0 0;
            font-size: 14px;
        }

        /* ---------- Isi Surat ---------- */
        .letter-intro {
            margin: 0 0 12px;
            font-size: 16px;
        }

        /* ---------- Tabel Identitas Pasien ---------- */
        .identity-table {
            margin: 0 0 22px 32px;
            border-collapse: collapse;
            width: calc(100% - 32px);
            table-layout: fixed;
            font-size: 16px;
        }

        .identity-table td {
            padding: 4px 8px;
            vertical-align: top;
        }

        .identity-table .col-label {
            width: 130px;
        }

        .identity-table .col-separator {
            width: 15px;
        }

        .identity-table .col-value {
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .identity-table .col-value-prewrap {
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
            white-space: pre-wrap;
        }

        /* ---------- Paragraf ---------- */
        .letter-description {
            text-align: justify;
            margin: 0 0 18px;
            font-size: 16px;
            white-space: pre-wrap;
        }

        .letter-closing {
            text-align: justify;
            margin: 0 0 18px;
            font-size: 16px;
        }

        /* ---------- Tanda Tangan ---------- */
        .signature {
            width: 280px;
            margin-left: auto;
            margin-top: 36px;
            text-align: center;
            font-size: 16px;
        }

        .signature p {
            margin: 0 0 10px;
        }

        .signature p:last-child {
            margin: 0;
        }

        .signature-space {
            height: 76px;
        }

        /* ---------- Print / @media ---------- */
        @page {
            size: A4;
            margin: 0;
        }

        @media print {
            .no-print-bar {
                display: none !important;
            }

            body {
                background: #fff;
            }

            .paper {
                box-shadow: none;
                border: 0;
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 18mm 17mm;
            }

            .paper-body {
                margin-top: 0;
            }
        }
    </style>
</head>

<body>
    {{-- ============================================================ --}}
    {{-- ACTION BAR (tidak ikut tercetak)                            --}}
    {{-- ============================================================ --}}
    <div class="no-print-bar">
        <span><i class="bi bi-printer me-2"></i>Surat Keterangan Berobat —
            {{ $medicalCertificate->certificate_number }}</span>
        <div class="bar-actions">
            <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
            <button class="btn-close-window" onclick="window.close()">✕ Tutup</button>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ISI SURAT (PAPER)                                           --}}
    {{-- ============================================================ --}}
    <div class="paper paper-body">

        {{-- Kop Surat --}}
        <div class="letterhead">
            <div class="letterhead-logo">
                <img src="{{ asset('images/logo_millennia.png') }}" alt="Logo Klinik Millennia">
            </div>
            <div class="letterhead-text">
                <h1>Klinik Millennia</h1>
                <p>Jl. Pramuka No. 34 Pengambangan Banjarmasin Timur 70237</p>
                <p>Telp (0511) 3272844 – No. Whatsapp 0813-4722-3211</p>
                <p>Email : klinikmillennia24@gmail.com</p>
            </div>
        </div>

        {{-- Judul Surat --}}
        <div class="letter-title">
            <h2>SURAT KETERANGAN BEROBAT</h2>
            <p>Nomor: {{ $medicalCertificate->certificate_number }}</p>
        </div>

        {{-- Pembuka --}}
        <p class="letter-intro">Menerangkan bahwa :</p>

        {{-- Tabel Identitas --}}
        <table class="identity-table">
            <tr>
                <td class="col-label">Nama</td>
                <td class="col-separator">:</td>
                <td class="col-value">{{ $medicalCertificate->patient_name }}</td>
            </tr>
            <tr>
                <td class="col-label">Umur</td>
                <td class="col-separator">:</td>
                <td class="col-value">{{ $medicalCertificate->patient_age ? $medicalCertificate->patient_age . ' tahun' : '-' }}</td>
            </tr>
            <tr>
                <td class="col-label">Pekerjaan</td>
                <td class="col-separator">:</td>
                <td class="col-value">{{ $medicalCertificate->occupation ?: '-' }}</td>
            </tr>
            <tr>
                <td class="col-label">Alamat</td>
                <td class="col-separator">:</td>
                <td class="col-value-prewrap">{{ $medicalCertificate->address ?: '-' }}</td>
            </tr>
        </table>

        {{-- Keterangan --}}
        <p class="letter-description">{{ $medicalCertificate->description }}</p>

        {{-- Penutup --}}
        <p class="letter-closing">Demikian surat keterangan ini dibuat agar dapat dipergunakan
            sebagaimana mestinya. Atas perhatian dan kerjasamanya kami ucapkan terimakasih.</p>

        {{-- Tanda Tangan --}}
        <div class="signature">
            <p>Banjarmasin, {{ $medicalCertificate->certificate_date_formatted }}</p>
            <p>Hormat Kami,</p>
            <div class="signature-space"></div>
            <p>{{ $medicalCertificate->signed_by ?: '(…………………………..)' }}</p>
        </div>
    </div>
</body>

</html>
