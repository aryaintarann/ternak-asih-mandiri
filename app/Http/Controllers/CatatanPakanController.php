<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatatanPakan;
use App\Models\Pakan;
use Illuminate\Support\Facades\DB;

class CatatanPakanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $catatan = DB::table('catatan_pakan')
            ->join('pakan', 'catatan_pakan.id_pakan', '=', 'pakan.id_pakan')
            ->select('catatan_pakan.*', 'pakan.nama_pakan')
            ->get();

        $title = 'Data Catatan Pemberian Pakan';
        return view('catatan.index', compact('title', 'catatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pakan = Pakan::all();
        $title = 'Tambah Catatan Pemberian Pakan';
        return view('catatan.create', compact('pakan', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pakan' => 'required',
            'jenis_pakan' => 'required|string',
            'jumlah' => 'required|numeric|min:1',
            'waktu' => 'required|date',
        ]);

        // Ambil data pakan
        $pakan = Pakan::findOrFail($request->id_pakan);

        // Cek apakah stok mencukupi
        if ($pakan->stok_pakan < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok pakan tidak mencukupi.');
        }

        // Buat catatan pemberian pakan
        $catatan = new CatatanPakan();
        $catatan->id_pakan = $request->id_pakan;
        $catatan->jenis_pakan = $request->jenis_pakan;
        $catatan->jumlah = $request->jumlah;
        $catatan->waktu = $request->waktu;
        $catatan->save();

        // Kurangi stok pakan
        $pakan->stok_pakan -= $request->jumlah;
        $pakan->save();

        return redirect()->route('catatan.index')->with('Sukses', 'Berhasil Tambah Catatan dan Kurangi Stok Pakan');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CatatanPakan $catatan)
    {
        $pakan = Pakan::all();
        $title = 'Edit Catatan Pemberian Pakan';
        return view('catatan.edit', compact('pakan', 'catatan', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CatatanPakan $catatan)
    {
        $request->validate([
            'id_pakan' => 'required',
            'jenis_pakan' => 'required|string',
            'jumlah' => 'required|numeric',
            'waktu' => 'required|date',
        ]);

        // Kembalikan stok lama
        $pakanLama = Pakan::find($catatan->id_pakan);
        if ($pakanLama) {
            $pakanLama->stok_pakan += $catatan->jumlah;
            $pakanLama->save();
        }

        // Kurangi dengan jumlah baru
        $pakanBaru = Pakan::findOrFail($request->id_pakan);
        if ($pakanBaru->stok_pakan < $request->jumlah) {
            // Kembalikan stok lama dulu sebelum redirect error
            if ($pakanLama) {
                $pakanLama->stok_pakan -= $catatan->jumlah;
                $pakanLama->save();
            }
            return redirect()->back()->with('error', 'Stok pakan tidak mencukupi.');
        }
        $pakanBaru->stok_pakan -= $request->jumlah;
        $pakanBaru->save();

        $update = [
            'id_pakan' => $request->id_pakan,
            'jenis_pakan' => $request->jenis_pakan,
            'jumlah' => $request->jumlah,
            'waktu' => $request->waktu,
        ];

        $catatan->update($update);

        return redirect()->route('catatan.index')->with('Sukses', 'Berhasil Edit Catatan Pemberian Pakan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $catatan = CatatanPakan::findOrFail($id);

        // Kembalikan stok pakan
        $pakan = Pakan::find($catatan->id_pakan);
        if ($pakan) {
            $pakan->stok_pakan += $catatan->jumlah;
            $pakan->save();
        }

        // Hapus catatan
        $catatan->delete();

        return redirect()->back()->with('Sukses', 'Berhasil Hapus Catatan dan Kembalikan Stok Pakan');
    }
}
