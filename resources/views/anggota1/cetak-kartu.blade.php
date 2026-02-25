<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Anggota TMCC</title>

    <!-- our style -->
    {{-- <link rel="stylesheet" href="style/style.css"> --}}

    <!-- google fonts poppin -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">

    <style>
        * {
            -webkit-print-color-adjust: exact !important;
            /* Chrome, Safari 6 – 15.3, Edge */
            color-adjust: exact !important;
            /* Firefox 48 – 96 */
            print-color-adjust: exact !important;
            /* Firefox 97+, Safari 15.4+ */
        }

        .biodata {
            text-align: left;
            width: 205px;
            color: white;
            margin-left: 120px;
            margin-top: -100px;
        }

        .biodata p {
            font-size: 12px;
            line-height: 1px;
        }

        .biodata h5 {
            margin-top: -15px;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            width: 324px;
            height: 204px;
            margin: auto;
            text-align: center;
            background-image: url('/images/idcard.png');
            background-size: cover;
        }

        .foto {
            width: 86px;
            padding-top: 65px;
            padding-right: 197px;
        }

     
    </style>
</head>

<body onload="window.print()">
    <div class="card">
        <img src="{{ asset('file/foto/'.$anggota->foto) }}" alt="" class="foto" style="width: 85px; height: 85px;">
        
        <div class="biodata">
            <h5 style="float: center;">
                @if ($anggota->id_kategori_anggota == 1)
                A - {{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}
                @elseif($anggota->id_kategori_anggota == 2)
                B - {{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}
                @else
                K - {{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}
                @endif
            </h5>
            <p style="font-size: 13px;">Nama : {{ $anggota->name }} </p>
            <p style="font-size: 13px;">Tanggal Lahir : {{ Carbon\Carbon::parse($anggota->tanggal_lahir)->isoFormat('D MMMM Y')  }} </p>
            <p style="font-size: 13px;">Jenis Kelamin : {{ $anggota->jenis_kelamin }} </p>
            <p style="font-size: 13px;">Jabatan : {{ $anggota->jabatan  }} </p>
            
        </div>
    </div>
</body>

</html>