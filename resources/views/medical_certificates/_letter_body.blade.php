<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
        <p style="margin:2px 0; font-size:13px; font-family:'Outfit',sans-serif; font-weight:400; color:#475569;">Jl.
            Pramuka No. 34 Pengambangan Banjarmasin Timur 70237</p>
        <p style="margin:2px 0; font-size:13px; font-family:'Outfit',sans-serif; font-weight:400; color:#475569;">Telp
            (0511) 3272844 – No. Whatsapp 0813-4722-3211</p>
        <p style="margin:2px 0; font-size:13px; font-family:'Outfit',sans-serif; font-weight:400; color:#475569;">Email
            : klinikmillennia24@gmail.com</p>
    </div>
</div>

<div class="letter-title" style="text-align:center;margin:8px 0 24px;">
    <h2 style="display:inline-block;margin:0;font-size:16px;font-weight:800;text-decoration:underline;">SURAT KETERANGAN
        BEROBAT</h2>
    <p id="prev_nomor" style="margin:8px 0 0;font-size:14px;">
        @isset($medicalCertificate)
            Nomor: {{ $medicalCertificate->certificate_number }}
        @else
            Nomor: -
        @endisset
    </p>
</div>

<p style="margin:0 0 12px;">Menerangkan bahwa :</p>

<table class="identity-table"
    style="margin:0 0 22px 32px;border-collapse:collapse;width:calc(100% - 32px);table-layout:fixed;">
    <tr>
        <td style="width:130px;padding:4px 8px;vertical-align:top;">Nama</td>
        <td style="width:15px;padding:4px 8px;vertical-align:top;">:</td>
        <td id="prev_nama"
            style="padding:4px 8px;vertical-align:top;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;">
            @isset($medicalCertificate)
                {{ $medicalCertificate->patient_name }}@else-
            @endisset
        </td>
    </tr>
    <tr>
        <td style="padding:4px 8px;vertical-align:top;">Umur</td>
        <td style="padding:4px 8px;vertical-align:top;">:</td>
        <td id="prev_umur"
            style="padding:4px 8px;vertical-align:top;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;">
            @isset($medicalCertificate)
                {{ $medicalCertificate->patient_age ? $medicalCertificate->patient_age . ' tahun' : '-' }}@else-
            @endisset
        </td>
    </tr>
    <tr>
        <td style="padding:4px 8px;vertical-align:top;">Pekerjaan</td>
        <td style="padding:4px 8px;vertical-align:top;">:</td>
        <td id="prev_pekerjaan"
            style="padding:4px 8px;vertical-align:top;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;">
            @isset($medicalCertificate)
                {{ $medicalCertificate->occupation ?: '-' }}@else-
            @endisset
        </td>
    </tr>
    <tr>
        <td style="padding:4px 8px;vertical-align:top;">Alamat</td>
        <td style="padding:4px 8px;vertical-align:top;">:</td>
        <td id="prev_alamat"
            style="padding:4px 8px;vertical-align:top;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;white-space:pre-wrap;">
            @isset($medicalCertificate)
                {{ $medicalCertificate->address ?: '-' }}@else-
            @endisset
        </td>
    </tr>
</table>

<p id="prev_keterangan"
    style="text-align:justify;margin:0 0 18px;white-space:pre-wrap;word-wrap:break-word;word-break:break-word;overflow-wrap:break-word;">
    @isset($medicalCertificate)
        {{ $medicalCertificate->description }}@else-
    @endisset
</p>

<p style="text-align:justify;margin:0 0 18px;">Demikian surat keterangan ini dibuat agar dapat dipergunakan sebagaimana
    mestinya. Atas perhatian dan kerjasamanya kami ucapkan terimakasih.</p>

<div class="signature" style="width:280px;margin-left:auto;margin-top:36px;text-align:center;">
    <p id="prev_tanggal" style="margin:0 0 10px;">
        @isset($medicalCertificate)
            Banjarmasin, {{ $medicalCertificate->certificate_date_formatted }}
        @else
            Banjarmasin, -
        @endisset
    </p>
    <p style="margin:0 0 10px;">Hormat Kami,</p>
    <div style="height:76px;"></div>
    <p id="prev_ttd" style="margin:0;">
        @isset($medicalCertificate)
            {{ $medicalCertificate->signed_by ?: '(…………………………..)' }}
        @else(…………………………..)
        @endisset
    </p>
</div>
