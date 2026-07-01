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
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f4f6;
            font-family: 'Times New Roman', Times, serif;
        }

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

        .no-print-bar button {
            background: #fff;
            color: #1e40af;
            border: 0;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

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
        }
    </style>
</head>

<body>
    <div class="no-print-bar">
        <span><i class="bi bi-printer me-2"></i>Surat Keterangan Berobat —
            {{ $medicalCertificate->certificate_number }}</span>
        <div style="display:flex;gap:10px;">
            <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
            <button onclick="window.close()" style="background:#fca5a5;color:#7f1d1d;">✕ Tutup</button>
        </div>
    </div>

    <div class="paper" style="margin-top:56px;">
        <div class="letterhead"
            style="position:relative; min-height:105px; padding-bottom:12px; border-bottom:4px double #000; margin-bottom:15px;">
            <div style="position:absolute; left:0; top:0; height:105px; display:flex; align-items:center;">
                <img src="{{ asset('images/logo_millennia.png') }}" alt="Logo Klinik Millennia"
                    style="height:100px; width:auto; object-fit:contain;">
            </div>
            <div class="letterhead-text" style="text-align:center; padding: 0 110px;">
                <h1
                    style="margin:0 0 4px; font-size:30px; font-weight:800; font-family:'Outfit',sans-serif; text-transform:none; color:#0f172a; letter-spacing:-0.5px; line-height:1.2;">
                    Klinik Millennia</h1>
                <p
                    style="margin:2px 0; font-size:13px; font-family:'Outfit',sans-serif; font-weight:400; color:#475569;">
                    Jl. Pramuka No. 34 Pengambangan Banjarmasin Timur 70237</p>
                <p
                    style="margin:2px 0; font-size:13px; font-family:'Outfit',sans-serif; font-weight:400; color:#475569;">
                    Telp (0511) 3272844 – No. Whatsapp 0813-4722-3211</p>
                <p
                    style="margin:2px 0; font-size:13px; font-family:'Outfit',sans-serif; font-weight:400; color:#475569;">
                    Email : klinikmillennia24@gmail.com</p>
            </div>
        </div>

        <div style="text-align:center;margin:8px 0 24px;">
            <h2 style="display:inline-block;margin:0;font-size:16px;font-weight:800;text-decoration:underline;">SURAT
                KETERANGAN BEROBAT</h2>
            <p style="margin:8px 0 0;font-size:14px;">Nomor: {{ $medicalCertificate->certificate_number }}</p>
        </div>

        <p style="margin:0 0 12px;">Menerangkan bahwa :</p>

        <table style="margin:0 0 22px 32px;border-collapse:collapse;width:calc(100% - 32px);table-layout:fixed;">
            <tr>
                <td style="width:130px;padding:4px 8px;vertical-align:top;">Nama</td>
                <td style="width:15px;padding:4px 8px;vertical-align:top;">:</td>
                <td
                    style="padding:4px 8px;vertical-align:top;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;white-space:pre-wrap;">
                    {{ $medicalCertificate->patient_name }}</td>
            </tr>
            <tr>
                <td style="padding:4px 8px;vertical-align:top;">Umur</td>
                <td style="padding:4px 8px;vertical-align:top;">:</td>
                <td
                    style="padding:4px 8px;vertical-align:top;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;white-space:pre-wrap;">
                    {{ $medicalCertificate->patient_age ? $medicalCertificate->patient_age . ' tahun' : '-' }}</td>
            </tr>
            <tr>
                <td style="padding:4px 8px;vertical-align:top;">Pekerjaan</td>
                <td style="padding:4px 8px;vertical-align:top;">:</td>
                <td
                    style="padding:4px 8px;vertical-align:top;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;white-space:pre-wrap;">
                    {{ $medicalCertificate->occupation ?: '-' }}</td>
            </tr>
            <tr>
                <td style="padding:4px 8px;vertical-align:top;">Alamat</td>
                <td style="padding:4px 8px;vertical-align:top;">:</td>
                <td
                    style="padding:4px 8px;vertical-align:top;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;white-space:pre-wrap;">
                    {{ $medicalCertificate->address ?: '-' }}</td>
            </tr>
        </table>

        <p style="text-align:justify;margin:0 0 18px;white-space:pre-wrap;">{{ $medicalCertificate->description }}</p>

        <p style="text-align:justify;margin:0 0 18px;">Demikian surat keterangan ini dibuat agar dapat dipergunakan
            sebagaimana mestinya. Atas perhatian dan kerjasamanya kami ucapkan terimakasih.</p>

        <div style="width:280px;margin-left:auto;margin-top:36px;text-align:center;">
            <p style="margin:0 0 10px;">Banjarmasin, {{ $medicalCertificate->certificate_date_formatted }}</p>
            <p style="margin:0 0 10px;">Hormat Kami,</p>
            <div style="height:76px;"></div>
            <p style="margin:0;">{{ $medicalCertificate->signed_by ?: '(…………………………..)' }}</p>
        </div>
    </div>
</body>

</html>
