<?php
use Illuminate\Support\Facades\DB;
$konf = DB::table('setting')->first();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan - {{ $konf->instansi_setting }}</title>
    <style>
        @page { margin: 20px 30px; }
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 10px; 
            color: #333; 
        }
        
        /* HELPER CLASSES */
        .w-100 { width: 100%; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .valign-top { vertical-align: top; }
        .mb-10 { margin-bottom: 10px; }
        .mt-20 { margin-top: 20px; }
        
        /* TABLE STYLES */
        table { border-collapse: collapse; width: 100%; }
        td, th { padding: 3px; }

        /* HEADER */
        .header-table td { vertical-align: middle; }
        .report-title { 
            font-size: 14px; 
            font-weight: bold; 
            text-transform: uppercase; 
            color: #00529c;
        }
        .report-subtitle {
            font-size: 10px;
            font-style: italic;
            color: #666;
        }

        /* INFO SECTION */
        .info-table { margin-bottom: 5px; }
        .info-table td { vertical-align: top; }
        .label-col { width: 100px; }
        .sep-col { width: 10px; text-align: center; }

        /* TRANSACTION TABLE */
        .trans-table { margin-top: 10px; border: 1px solid #00529c; }
        .trans-table th {
            background-color: #00529c;
            color: #ffffff;
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #004080;
        }
        .trans-table th span {
            display: block;
            font-weight: normal;
            font-style: italic;
            font-size: 8px;
            color: #e0e0e0;
        }
        .trans-table td {
            border: 1px solid #ccc;
            padding: 6px 5px;
        }
        .trans-table tr:nth-child(even) { background-color: #f2f7fb; }

        /* SUMMARY */
        .summary-table { 
            margin-top: 0;
            border: 1px solid #ccc; 
            border-top: none;
            background-color: #f9f9f9;
        }
        .summary-table td { padding: 8px; }

        /* SIGNATURE */
        .signature-section { margin-top: 40px; }
    </style>
</head>
<body>

    <!-- HEADER TABLE -->
    <table class="header-table w-100 mb-10">
        <tr>
            <td width="60%">
                <img src="{{ public_path('logo.png') }}" style="height: 60px; max-width: 200px;">
            </td>
            <td width="40%" class="text-right valign-top">
                <div class="report-title">LAPORAN TRANSAKSI FINANSIAL</div>
                <div class="report-subtitle">STATEMENT OF FINANCIAL TRANSACTION</div>
                <div style="font-size: 9px; font-style: italic; margin-top: 5px;">
                    Halaman 1 dari 1<br>Page 1 of 1
                </div>
            </td>
        </tr>
    </table>

    <hr style="border: 0; border-top: 2px solid #00529c; margin-bottom: 20px;">

    <!-- INFO CONTAINER TABLE (2 Columns) -->
    <table class="w-100 mb-10">
        <tr>
            <!-- LEFT COLUMN: Customer Info -->
            <td width="55%" class="valign-top">
                <div style="font-style: italic; margin-bottom: 5px;">Kepada Yth. / To :</div>
                <div class="text-bold" style="font-size: 11px; margin-bottom: 5px; text-transform: uppercase;">
                    {{ $konf->instansi_setting }}
                </div>
                <div>
                    {{ $konf->alamat_setting }}<br>
                    {{ $konf->no_hp_setting }}<br>
                    {{ $konf->email_setting }}
                </div>
            </td>
            
            <!-- RIGHT COLUMN: Report & Account Info -->
            <td width="45%" class="valign-top">
                <table class="info-table">
                    <tr>
                        <td class="label-col">Tanggal Laporan<br><i>Statement Date</i></td>
                        <td class="sep-col">:</td>
                        <td>{{ date('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label-col">Periode Transaksi<br><i>Transaction Period</i></td>
                        <td class="sep-col">:</td>
                        <td>
                            {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/y') }} - 
                            {{ \Carbon\Carbon::now()->endOfMonth()->format('d/m/y') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col">Nama Produk<br><i>Product Name</i></td>
                        <td class="sep-col">:</td>
                        <td>Sistem Keuangan Ayam</td>
                    </tr>
                    <tr>
                        <td class="label-col">Valuta<br><i>Currency</i></td>
                        <td class="sep-col">:</td>
                        <td>IDR</td>
                    </tr>
                    <tr>
                        <td class="label-col">Alamat Unit Kerja<br><i>Business Unit Address</i></td>
                        <td class="sep-col">:</td>
                        <td>{{ $konf->alamat_setting }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- TRANSACTION TABLE -->
    <table class="trans-table w-100">
        <thead>
            <tr>
                <th width="12%">Tanggal<span>Date</span></th>
                <th width="33%">Uraian Transaksi<span>Description</span></th>
                <th width="10%">Teller<span>User ID</span></th>
                <th width="15%" class="text-right">Debet<span>Debit</span></th>
                <th width="15%" class="text-right">Kredit<span>Credit</span></th>
                <th width="15%" class="text-right">Saldo<span>Balance</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach($processedMutasi as $item)
            <tr>
                <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/y H:i') }}</td>
                <td>{{ $item['uraian'] }}</td>
                <td>ADMIN</td>
                <td class="text-right">{{ $item['tipe'] == 'D' ? number_format($item['nominal'], 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ $item['tipe'] == 'K' ? number_format($item['nominal'], 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ number_format($item['saldo'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- SUMMARY SECTION -->
    <table class="summary-table w-100">
        <tr class="text-center" style="background-color: #eaf4fc;">
            <td width="25%">Saldo Awal<br><i>Opening Balance</i></td>
            <td width="25%">Total Debet<br><i>Total Debit</i></td>
            <td width="25%">Total Kredit<br><i>Total Credit</i></td>
            <td width="25%">Saldo Akhir<br><i>Closing Balance</i></td>
        </tr>
        <tr class="text-center text-bold" style="font-size: 11px;">
            <td>{{ number_format($saldoAwal, 0, ',', '.') }}</td>
            <td>{{ number_format($totalDebet, 0, ',', '.') }}</td>
            <td>{{ number_format($totalKredit, 0, ',', '.') }}</td>
            <td>{{ number_format($saldoAkhir, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="mt-20" style="border-top: 1px solid #ccc; padding-top: 5px; font-style: italic; color: #666;">
        # SELESAI / END OF STATEMENT #
    </div>

    <!-- SIGNATURE SECTION -->
    <table class="signature-section w-100">
        <tr>
            <td width="60%"></td>
            <td width="40%" class="text-center">
                <div>
                    {{ $konf->alamat_setting }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </div>
                <div class="mt-20">Disetujui oleh,</div>
                <div style="margin-top: 70px;">
                    <u class="text-bold" style="font-size: 11px;">I Made Miasa</u><br>
                    <span>Owner</span>
                </div>
            </td>
        </tr>
    </table>

    <div class="mt-20 text-right" style="font-size: 8px; color: #aaa;">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>

</body>
</html>