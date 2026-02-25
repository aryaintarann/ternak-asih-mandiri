<?php

namespace App\Http\Controllers;

use App\Models\KategoriPakan;
use App\Models\Pakan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PakanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pakan = DB::table('pakan')
            ->join('kategori_pakan', 'pakan.id_kategori_pakan', 'kategori_pakan.id_kategori_pakan')
            ->get();
        $title = 'Data Pakan';
        return view('pakan.index', compact('title', 'pakan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pakan = Pakan::all();
        $kategori_pakan = KategoriPakan::all();

        $title = 'Tambah Data Pakan';
        return view('pakan.create', compact('kategori_pakan', 'pakan', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori_pakan' => 'required',
            'nama_pakan' => 'required',
            'stok_pakan' => 'required|integer|min:1',
            'deskripsi_pakan' => 'required',
            'supplier' => 'required',
            'biaya_pakan' => 'required|numeric|min:0',
        ]);

        $pakan = new Pakan();
        $pakan->id_kategori_pakan = $request->id_kategori_pakan;
        $pakan->nama_pakan = $request->nama_pakan;
        $pakan->deskripsi_pakan = $request->deskripsi_pakan;
        $pakan->supplier = $request->supplier;
        $pakan->stok_pakan = $request->stok_pakan;
        $pakan->biaya_pakan = $request->biaya_pakan;

        $pakan->save();

        // Upload bukti pengeluaran jika ada
        $namabukti = null;
        if ($request->hasFile('bukti_pengeluaran') && $request->file('bukti_pengeluaran')->isValid()) {
            $bukti = $request->file('bukti_pengeluaran');
            $namabukti = 'BuktiPakan' . date('Ymdhis') . '.' . $bukti->getClientOriginalExtension();
            $bukti->move(public_path('file/pengeluaran'), $namabukti);
        }

        // Hitung total biaya dan simpan ke pengeluaran
        $total = $request->stok_pakan * $request->biaya_pakan;

        Pengeluaran::create([
            'keterangan_pengeluaran' => 'Pengadaan Pakan ' . $request->nama_pakan . ' (jumlah: ' . $request->stok_pakan . ')',
            'nominal_pengeluaran' => $total,
            'tanggal_pengeluaran' => Carbon::now()->toDateString(),
            'bukti_pengeluaran' => $namabukti,
        ]);

        return redirect()->route('pakan.index')->with('Sukses', 'Berhasil Tambah Pakan');
    }


    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pakan $pakan)
    {
        $kategori_pakan = KategoriPakan::all();

        $title = 'Edit Data Pakan';
        return view('pakan.edit', compact('kategori_pakan', 'title', 'pakan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pakan $pakan)
    {
        $namafile = $pakan->gambar_pakan;
        $update = [
            'id_kategori_pakan' => $request->id_kategori_pakan,
            'nama_pakan' => $request->nama_pakan,
            'deskripsi_pakan' => $request->deskripsi_pakan,
            'supplier' => $request->supplier,
            'stok_pakan' => $request->stok_pakan,
            'biaya_pakan' => $request->biaya_pakan,

        ];

        $pakan->update($update);
        return redirect()->route('pakan.index')->with('Sukses', 'Berhasil Edit Data Pakan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hapus = Pakan::findorfail($id);

        // delete data dri database
        $hapus->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Data Pakan');
    }
}
