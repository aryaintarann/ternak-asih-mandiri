<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Dashboard';

        $batas_minimum_stok = 25;

        /*
    |--------------------------------------------------------------------------
    | STOK PAKAN (TIDAK DIGABUNG)
    |--------------------------------------------------------------------------
    */
        $stok_pakan = DB::table('pakan')
            ->select('id_pakan', 'nama_pakan', 'stok_pakan')
            ->get()
            ->map(function ($item) use ($batas_minimum_stok) {

                // Tambahkan status stok per item
                $item->perlu_pengadaan = $item->stok_pakan <= $batas_minimum_stok;
                $item->stok_aman = $item->stok_pakan > $batas_minimum_stok;

                return $item;
            });

        /*
    |--------------------------------------------------------------------------
    | DATA LAIN
    |--------------------------------------------------------------------------
    */
        /*
|--------------------------------------------------------------------------
| STOK VITAMIN (TIDAK DIGABUNG)
|--------------------------------------------------------------------------
*/

        $stok_vitamin = DB::table('vitamin')
            ->select('id_vitamin', 'nama_vitamin', 'stok_vitamin')
            ->get()
            ->map(function ($item) use ($batas_minimum_stok) {

                $item->perlu_pengadaan = $item->stok_vitamin <= $batas_minimum_stok;
                $item->stok_aman = $item->stok_vitamin > $batas_minimum_stok;

                return $item;
            });



        $nominal_pemasukan = DB::table('pemasukan')->sum('nominal_pemasukan');
        $nominal_pengeluaran = DB::table('pengeluaran')->sum('nominal_pengeluaran');
        $saldo = $nominal_pemasukan - $nominal_pengeluaran;

        $kondisi_kandang = DB::table('kandang')
            ->select('nama_kandang', 'kondisi_kandang')
            ->get();

        $monthly_pemasukan = DB::table('pemasukan')
            ->selectRaw("DATE_FORMAT(tanggal_pemasukan, '%Y-%m') as periode, SUM(nominal_pemasukan) as total")
            ->groupBy('periode')
            ->orderBy('periode')
            ->pluck('total', 'periode');

        $monthly_pengeluaran = DB::table('pengeluaran')
            ->selectRaw("DATE_FORMAT(tanggal_pengeluaran, '%Y-%m') as periode, SUM(nominal_pengeluaran) as total")
            ->groupBy('periode')
            ->orderBy('periode')
            ->pluck('total', 'periode');

        // Mengambil data kematian per kandang untuk Total Kematian Widget
        $kematian_per_kandang = DB::table('catatan_kondisi_ayam')
            ->join('kandang', 'catatan_kondisi_ayam.id_kandang', '=', 'kandang.id_kandang')
            ->select('kandang.nama_kandang', DB::raw('SUM(catatan_kondisi_ayam.jumlah_kematian) as total_kematian'))
            ->groupBy('kandang.nama_kandang')
            ->pluck('total_kematian', 'nama_kandang');

        // Persiapan Data Grafik Kematian per Kandang per Bulan
        // 1. Ambil semua periode bulan yang ada di database
        $all_months = DB::table('catatan_kondisi_ayam')
            ->selectRaw("DATE_FORMAT(waktu, '%Y-%m') as periode")
            ->distinct()
            ->orderBy('periode')
            ->pluck('periode');

        // 2. Ambil semua kandang
        $all_kandangs = DB::table('kandang')->select('id_kandang', 'nama_kandang')->get();

        // 3. Ambil data kematian dikelompokkan berdasarkan periode dan kandang
        $raw_kematian = DB::table('catatan_kondisi_ayam')
            ->selectRaw("DATE_FORMAT(waktu, '%Y-%m') as periode, id_kandang, SUM(jumlah_kematian) as total")
            ->groupBy('periode', 'id_kandang')
            ->get();

        // 4. Struktur data untuk Chart.js
        $chart_kematian_data = [];
        foreach ($all_kandangs as $kandang) {
            $data_per_bulan = [];
            foreach ($all_months as $bulan) {
                // Cari data yang cocok untuk kandang ini di bulan ini
                $record = $raw_kematian->first(function ($item) use ($kandang, $bulan) {
                    return $item->id_kandang == $kandang->id_kandang && $item->periode == $bulan;
                });
                $data_per_bulan[] = $record ? $record->total : 0;
            }

            $chart_kematian_data[] = [
                'label' => $kandang->nama_kandang,
                'data' => $data_per_bulan,
                // Warna akan di-generate di frontend atau bisa dikirim dari sini
                // Kita kirim data mentah saja dulu
            ];
        }

        $kapasitas_kandang = DB::table('kandang')
            ->select('nama_kandang', 'kapasitas_kandang')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | ROLE USER
    |--------------------------------------------------------------------------
    */
        $user = Auth::user();

        $isAnakKandang = $user && $user->id_kategori_user == 4;
        $isAdmin = $user && $user->id == 1;
        $isOwner = $user && $user->id_kategori_user == 5;

        return view('dashboard.index', compact(
            'title',
            'stok_pakan',
            'stok_vitamin',
            'nominal_pemasukan',
            'nominal_pengeluaran',
            'saldo',
            'kondisi_kandang',
            'monthly_pemasukan',
            'monthly_pengeluaran',
            'kapasitas_kandang',
            'kematian_per_kandang',
            'isAnakKandang',
            'isAdmin',
            'isOwner',
            'all_months',
            'chart_kematian_data'



        ));
    }
}
