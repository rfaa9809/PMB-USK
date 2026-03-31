<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Kartu Mahasiswa - {{ $calonMahasiswa->nim }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            width: 85.6mm;
            height: 54mm;
        }

        .kartu {
            width: 85.6mm;
            height: 54mm;
            background-color: #1a3a6e;
            position: relative;
            overflow: hidden;
        }

        .strip-top {
            width: 100%;
            height: 8mm;
            background-color: #c9a84c;
        }

        .strip-top-label {
            font-size: 5pt;
            font-weight: bold;
            color: #1a3a6e;
            letter-spacing: 1pt;
            text-transform: uppercase;
            padding: 2mm 3mm;
            display: block;
        }

        .strip-bottom {
            width: 100%;
            height: 3mm;
            background-color: #c9a84c;
            position: absolute;
            bottom: 0;
            left: 0;
        }

        .content {
            padding: 2mm 3mm;
        }

        .header {
            border-bottom: 0.3mm solid rgba(201, 168, 76, 0.5);
            padding-bottom: 1.5mm;
            margin-bottom: 2mm;
        }

        .header h1 {
            font-size: 7pt;
            font-weight: bold;
            color: #ffffff;
            letter-spacing: 0.5pt;
            text-transform: uppercase;
        }

        .header p {
            font-size: 5pt;
            color: #c9a84c;
        }

        /* Pakai TABLE bukan flexbox — DomPDF lebih support ini */
        .body-table {
            width: 100%;
            border-collapse: collapse;
        }

        .body-table td {
            vertical-align: top;
            padding: 0;
        }

        .td-foto {
            width: 20mm;
            padding-right: 2mm;
        }

        .foto-wrapper {
            width: 18mm;
            height: 22mm;
            border: 0.5mm solid #c9a84c;
            overflow: hidden;
        }

        .foto-wrapper img {
            width: 18mm;
            height: 22mm;
            object-fit: cover;
        }

        .td-info {
            padding-right: 2mm;
        }

        .info-row {
            margin-bottom: 1.5mm;
        }

        .info-row .label {
            font-size: 4.5pt;
            color: #c9a84c;
            text-transform: uppercase;
            letter-spacing: 0.3pt;
        }

        .info-row .value {
            font-size: 6pt;
            color: #ffffff;
            font-weight: bold;
        }

        .nim-box {
            margin-top: 1.5mm;
            padding: 1mm 2mm;
            background-color: #2a4d8e;
            border-left: 1mm solid #c9a84c;
        }

        .nim-box .label {
            font-size: 4pt;
            color: #c9a84c;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
        }

        .nim-box .value {
            font-size: 7pt;
            color: #ffffff;
            font-weight: bold;
            letter-spacing: 0.5pt;
        }

        .td-qr {
            width: 18mm;
            text-align: center;
            vertical-align: middle;
        }

        .td-qr img {
            width: 16mm;
            height: 16mm;
            background-color: white;
            padding: 1mm;
        }

        .qr-label {
            font-size: 4pt;
            color: rgba(255,255,255,0.5);
            text-align: center;
            margin-top: 1mm;
        }
    </style>
</head>
<body>
    <div class="kartu">

        <!-- Strip atas gold -->
        <div class="strip-top">
            <span class="strip-top-label">Kartu Mahasiswa</span>
        </div>

        <!-- Konten -->
        <div class="content">

            <!-- Header -->
            <div class="header">
                <h1>Universitas SK</h1>
                <p>PMB Tahun Akademik {{ $calonMahasiswa->created_at->format('Y') }}/{{ $calonMahasiswa->created_at->addYear()->format('Y') }}</p>
            </div>

            <!-- Body pakai TABLE bukan flex -->
            <table class="body-table">
                <tr>
                    <!-- Kolom Foto -->
                    <td class="td-foto">
                        <div class="foto-wrapper">
                            <img src="{{ storage_path('app/public/' . $daftarUlang->foto_diri) }}">
                        </div>
                    </td>

                    <!-- Kolom Info -->
                    <td class="td-info">
                        <div class="info-row">
                            <div class="label">Nama Lengkap</div>
                            <div class="value">{{ $calonMahasiswa->nama_lengkap }}</div>
                        </div>
                        <div class="info-row">
                            <div class="label">NIK</div>
                            <div class="value">{{ $calonMahasiswa->nik }}</div>
                        </div>
                        <div class="info-row">
                            <div class="label">Program Studi</div>
                            <div class="value">{{ $calonMahasiswa->jurusan_pilihan }}</div>
                        </div>
                        <div class="info-row">
                            <div class="label">Tahun Masuk</div>
                            <div class="value">{{ $calonMahasiswa->created_at->format('Y') }}</div>
                        </div>
                        <div class="nim-box">
                            <div class="label">NIM</div>
                            <div class="value">{{ $calonMahasiswa->nim }}</div>
                        </div>
                    </td>

                    <!-- Kolom QR -->
                    <td class="td-qr">
                        <img src="{{ $qrBase64 }}">
                        <div class="qr-label">Scan untuk<br>verifikasi</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Strip bawah gold -->
        <div class="strip-bottom"></div>

    </div>
</body>
</html>