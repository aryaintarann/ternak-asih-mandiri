<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;


class IuranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->id_kategori_anggota === null) {
            $data = DB::table('users')
                ->join('iuran', 'users.id', '=', 'iuran.user_id')
                ->get();
        } else {
            $data = DB::table('users')
                ->join('iuran', 'users.id', '=', 'iuran.user_id')
                ->where('iuran.user_id', '=', Auth::user()->id)
                ->get();
        }

        return view('iuran/index', [
            'title' => 'Data Iuran',
            'data' => $data
        ]);
    }


    public function store(Request $request)
    {
        $bulan = Carbon::now();

        $users = DB::table('users')->get();

        foreach ($users as $user) {
            // Periksa kategori anggota
            if ($user->id_kategori_anggota == 2) {
                $jenis_kategori_iuran = 'Pengurus';
                $jumlah_tagihan = 60000;
            } else {
                $jenis_kategori_iuran = 'Anggota';
                $jumlah_tagihan = 24000;
            }

            // Buat data iuran
            $iuran = new Iuran();
            $iuran->user_id = $user->id;
            $iuran->jenis_iuran = $jenis_kategori_iuran;
            $iuran->jumlah_tagihan = $jumlah_tagihan;
            $iuran->status = 'Belum Bayar';
            $iuran->jatuh_tempo = Carbon::parse($bulan)->addMonth()->format('Y-m-t');
            $iuran->save();
        }

        return redirect('iuran')->with('tambah', 'Data Iuran Berhasil dibuat!');
    }



    public function edit(Request $request)
    {
        $data = DB::table('users')
            ->join('iuran', 'users.id', '=', 'iuran.user_id')
            ->get();

        $oldData = DB::table('jenis_iuran')->get();
        return view('iuran.ubah', [
            'title' => 'Form ubah data iuran',
            'data' => $data,
            'oldData' => $oldData
        ]);
    }



    public function bayar($id)
    {
        $data = DB::table('iuran')->where('user_id', '=', $id)->get();
        return view('iuran.bayar', [
            'title' => 'Form Pembayaran Iuran',
            'data' => $data
        ]);
    }

    public function pembayaran(Request $request)
    {
        $request->validate([
            'struk_pembayaran' => 'image|required'
        ]);

        // upload file
        $file = $request->file('struk_pembayaran');
        $namafile = 'pembayaran' . date('Ymdhis') . '.' . $request->file('struk_pembayaran')->getClientOriginalExtension();

        $file->move(public_path('file/struk pembayaran'), $namafile);

        DB::table('iuran')->where('user_id', '=', $request->user_id)->update([
            'status' => 'Menunggu Konfirmasi',
            'struk_pembayaran' => $namafile
        ]);

        return redirect('iuran')->with('update', 'Pembayaran berhasil!, Silahkan mengecek status pembayaran secara berkala');
    }

    public function verifikasi($id)
    {
        DB::table('iuran')->where('user_id', '=', $id)->update([
            'status' => 'Lunas'
        ]);

        return redirect('iuran')->with('Verifikasi', 'Verifikasi Pembayaran Sukses!');
    }

    public function destroy($id)
    {
        $iuran = Iuran::find($id);
        $iuran->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Iuran');
    }
}
