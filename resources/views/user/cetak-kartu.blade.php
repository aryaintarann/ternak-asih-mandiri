<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Anggota Ternak Asih Mandiri</title>

    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">

    <style>
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        .card {
            width: 324px;
            height: 204px;
            margin: 40px auto;
            background-image: url('/images/bg_ayam.jpg'); /* Ganti dengan gambar ayam ternak */
            background-size: cover;
            background-position: center;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .foto {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 75px;
            height: 75px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #fff;
        }

        .qrcode {
            position: absolute;
            top: 20px;
            right: 15px;
        }

        .biodata {
            position: absolute;
            bottom: 15px;
            left: 20px;
            right: 20px;
            color: #fff;
            font-size: 10px;
        }

        .biodata p {
            margin: 2px 0;
        }

        .kta {
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="card">
        <!-- Foto -->
        <img src="{{ asset('file/foto/'.$user->foto) }}" alt="Foto User" class="foto">

        <!-- QR Code -->
        <div class="qrcode">
            {!! QrCode::size(45)->generate('https://tmcc-indonesia.ord/'.$user->id) !!}
        </div>

        <!-- Biodata -->
        <div class="biodata">
            <p class="kta">No. KTA:
                <b>
                @if ($user->id_kategori_user == 1)
                    A - {{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}
                @elseif($user->id_kategori_user == 2)
                    B - {{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}
                @else
                    K - {{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}
                @endif
                </b>
            </p>
            <p>Nama: {{ $user->name }}</p>
            <p>TTL: {{ $user->tempat_lahir }}, {{ \Carbon\Carbon::parse($user->tanggal_lahir)->isoFormat('D MMMM Y') }}</p>
            <p>Alamat: {{ $user->alamat }}</p>
        </div>
    </div>
</body>
</html>
