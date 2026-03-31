<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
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
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #1d4ed8 100%);
            border-radius: 8px;
            padding: 8px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        /* Watermark lingkaran dekoratif */
        .watermark {
            position: absolute;
            top: -20px;
            right: -20px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .watermark-2 {
            position: absolute;
            bottom: -30px;
            left: -10px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }

        .header {
            border-bottom: 1px solid rgba(255,255,255,0.3);
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .header h1 {
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 7px;
            opacity: 0.8;
        }

        .body {
            display: flex;
            gap: 8px;
        }

        .foto {
            width: 35mm;
            height: 35mm;
            border: 2px solid rgba(255,255,255,0.5);
            border-radius: 4px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .info {
            flex: 1;
        }

        .info-row {
            margin-bottom: 3px;
        }

        .info-row .label {
            font-size: 6px;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-row .value {
            font-size: 8px;
            font-weight: bold;
        }

        .nim-box {
            background: rgba(255,255,255,0.15);
            border-radius: 4px;
            padding: 3px 6px;
            margin-top: 4px;
        }

        .nim-box .label {
            font-size: 6px;
            opacity: 0.7;
        }

        .nim-box .value {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .qr-section {
            position: absolute;
            bottom: 8px;
            right: 8px;
        }

        .qr-section img {
            width: 25mm;
            height: 25mm;
            background: white;
            padding: 2px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="kartu">
        <!-- Dekorasi watermark -->
        <div class="watermark"></div>
        <div class="watermark-2"></div>

        <!-- Header -->
        <div class="header">
            <h1>UNIVERSITAS SK</h1>
            <p>KARTU MAHASISWA — PMB {{ $calonMahasiswa->created_at->format('Y') }}</p>
        </div>

        <!-- Body -->
        <div class="body">
            <!-- Foto -->
            <div class="foto">
                <img src="{{ storage_path('app/public/' . $daftarUlang->foto_diri) }}">
            </div>

            <!-- Info -->
            <div class="info">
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
            </div>
        </div>

        <!-- QR Code -->
        <div class="qr-section">
            <img src="https://chart.googleapis.com/chart?chs=100x100&cht=qr&chl={{ urlencode($calonMahasiswa->nim) }}">
        </div>
    </div>
</body>
</html>