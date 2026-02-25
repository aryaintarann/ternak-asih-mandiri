<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SaldoController extends Controller
{
    public function hitungSaldo()
    {
        $title = 'Data Saldo';
        $setting = Setting::first();
        $totalPemasukan = Pemasukan::sum('nominal_pemasukan');
        $totalPengeluaran = Pengeluaran::sum('nominal_pengeluaran');
        $hutang = 0;

        // Check if total_pengeluaran is greater than total_pemasukan
        if ($totalPengeluaran > $totalPemasukan) {
            $saldo = 0;
            $hutang = $totalPengeluaran - $totalPemasukan;

            // You can save the $hutang value to the database or perform other actions as needed.
            // Example: Hutang::create(['nominal_hutang' => $hutang]);
        } else {
            $saldo = $totalPemasukan - $totalPengeluaran;
        }

        return view('saldo.index', compact('saldo', 'title', 'hutang', 'setting'));
    }

    public function exportExcel()
    {
        return Excel::download(new LaporanExport, 'laporan-saldo.xlsx');
    }

    public function exportPDF()
    {
        $pemasukan = Pemasukan::select('keterangan_pemasukan', 'nominal_pemasukan', 'tanggal_pemasukan', 'created_at')->get();
        $pengeluaran = Pengeluaran::select('keterangan_pengeluaran', 'nominal_pengeluaran', 'tanggal_pengeluaran', 'created_at')->get();

        // Gabungkan dan standarisasi data
        $mutasi = collect();
        foreach ($pemasukan as $m) {
            $mutasi->push([
                'tanggal' => $m->tanggal_pemasukan,
                'uraian' => $m->keterangan_pemasukan,
                'tipe' => 'K', // Kredit (Pemasukan)
                'nominal' => $m->nominal_pemasukan,
                'created_at' => $m->created_at ?? $m->tanggal_pemasukan
            ]);
        }
        foreach ($pengeluaran as $k) {
            $mutasi->push([
                'tanggal' => $k->tanggal_pengeluaran,
                'uraian' => $k->keterangan_pengeluaran,
                'tipe' => 'D', // Debet (Pengeluaran)
                'nominal' => $k->nominal_pengeluaran,
                'created_at' => $k->created_at ?? $k->tanggal_pengeluaran
            ]);
        }

        // Urutkan berdasarkan tanggal, lalu created_at
        $mutasi = $mutasi->sort(function ($a, $b) {
            if ($a['tanggal'] == $b['tanggal']) {
                return $a['created_at'] <=> $b['created_at'];
            }
            return $a['tanggal'] <=> $b['tanggal'];
        });

        // Hitung Saldo Berjalan
        $saldo = 0;
        $processedMutasi = [];
        $totalDebet = 0;
        $totalKredit = 0;

        foreach ($mutasi as $item) {
            if ($item['tipe'] == 'D') {
                $saldo -= $item['nominal'];
                $totalDebet += $item['nominal'];
            } else {
                $saldo += $item['nominal'];
                $totalKredit += $item['nominal'];
            }
            $item['saldo'] = $saldo;
            $processedMutasi[] = $item;
        }

        $saldoAwal = 0; // Asumsi mulai dari 0 untuk total semua transaksi
        $saldoAkhir = $saldo;

        $pdf = FacadePdf::loadView('saldo.export-pdf', compact(
            'processedMutasi', 
            'saldoAwal', 
            'saldoAkhir', 
            'totalDebet', 
            'totalKredit'
        ));
        
        // Setup paper size to A4
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('laporan-keuangan.pdf');
    }
}
