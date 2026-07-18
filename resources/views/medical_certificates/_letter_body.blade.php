<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* =====================================================
       LETTER BODY - SURAT KETERANGAN BEROBAT
       Klinik Millennia
       ===================================================== */

    /* ---------- Fonts ---------- */
    .letterhead h1,
    .letterhead p {
        font-family: 'Outfit', sans-serif;
    }

    /* ---------- Letterhead / Kop Surat ---------- */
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
        text-transform: none;
        color: #0f172a;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    .letterhead-text p {
        margin: 2px 0;
        font-size: 13px;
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

    .letter-title #prev_nomor {
        margin: 8px 0 0;
        font-size: 14px;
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

    /* ---------- Paragraf Isi Surat ---------- */
    .letter-intro {
        margin: 0 0 12px;
        font-size: 16px;
    }

    #prev_keterangan {
        text-align: justify;
        margin: 0 0 18px;
        font-size: 16px;
        white-space: pre-wrap;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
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

    .signature #prev_ttd {
        margin: 0;
    }

    .signature-space {
        height: 76px;
    }
</style>

{{-- ============================================================ --}}
{{-- KETERANGAN KOP SURAT                                        --}}
{{-- ============================================================ --}}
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

{{-- ============================================================ --}}
{{-- JUDUL SURAT                                                  --}}
{{-- ============================================================ --}}
<div class="letter-title">
    <h2>SURAT KETERANGAN BEROBAT</h2>
    <p id="prev_nomor">
        @isset($medicalCertificate)
            Nomor: {{ $medicalCertificate->certificate_number }}
        @else
            Nomor: -
        @endisset
    </p>
</div>

{{-- ============================================================ --}}
{{-- ISI SURAT                                                    --}}
{{-- ============================================================ --}}
<p class="letter-intro">Menerangkan bahwa :</p>

<table class="identity-table">
    <tr>
        <td class="col-label">Nama</td>
        <td class="col-separator">:</td>
        <td id="prev_nama" class="col-value">
            @isset($medicalCertificate){{ $medicalCertificate->patient_name }}@else-@endisset
        </td>
    </tr>
    <tr>
        <td class="col-label">Umur</td>
        <td class="col-separator">:</td>
        <td id="prev_umur" class="col-value">
            @isset($medicalCertificate){{ $medicalCertificate->patient_age ? $medicalCertificate->patient_age . ' tahun' : '-' }}@else-@endisset
        </td>
    </tr>
    <tr>
        <td class="col-label">Pekerjaan</td>
        <td class="col-separator">:</td>
        <td id="prev_pekerjaan" class="col-value">
            @isset($medicalCertificate){{ $medicalCertificate->occupation ?: '-' }}@else-@endisset
        </td>
    </tr>
    <tr>
        <td class="col-label">Alamat</td>
        <td class="col-separator">:</td>
        <td id="prev_alamat" class="col-value">
            @isset($medicalCertificate){{ $medicalCertificate->address ?: '-' }}@else-@endisset
        </td>
    </tr>
</table>

<p id="prev_keterangan">@isset($medicalCertificate){{ $medicalCertificate->description }}@else-@endisset</p>

<p class="letter-closing">Demikian surat keterangan ini dibuat agar dapat dipergunakan sebagaimana mestinya. Atas perhatian dan kerjasamanya kami ucapkan terimakasih.</p>

{{-- ============================================================ --}}
{{-- TANDA TANGAN                                                 --}}
{{-- ============================================================ --}}
<div class="signature">
    <p id="prev_tanggal">
        @isset($medicalCertificate)Banjarmasin, {{ $medicalCertificate->certificate_date_formatted }}@else Banjarmasin, -@endisset
    </p>
    <p>Hormat Kami,</p>
    <div class="signature-space"></div>
    <p id="prev_ttd">
        @isset($medicalCertificate){{ $medicalCertificate->signed_by ?: '(…………………………..)' }}@else(…………………………..)<br>
        @endisset
    </p>
</div>
