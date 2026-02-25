<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatatanVitamin;

use App\Models\Vitamin;
use Illuminate\Support\Facades\DB;

class CatatanVitaminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $catatan_vitamin = DB::table('catatan_vitamin')
            ->join('vitamin', 'catatan_vitamin.id_vitamin', '=', 'vitamin.id_vitamin')
            ->select('catatan_vitamin.*', 'vitamin.nama_vitamin')
            ->get();

        $title = 'Data Catatan Pemberian Vitamin';
        return view('catatan_vitamin.index', compact('title', 'catatan_vitamin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vitamin = Vitamin::all();
        $title = 'Tambah Catatan Pemberian Vitamin';
        return view('catatan_vitamin.create', compact('vitamin', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_vitamin' => 'required',
            'jenis_vitamin' => 'required|string',
            'dosis' => 'required|string',
            'jumlah' => 'required|numeric|min:1',
            'waktu' => 'required|date',
        ]);

        // Ambil data vitamin
        $vitamin = Vitamin::findOrFail($request->id_vitamin);

        // Cek apakah stok mencukupi
        if ($vitamin->stok_vitamin < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok vitamin tidak mencukupi.');
        }

        // Buat catatan pemberian vitamin
        $catatan_vitamin = new CatatanVitamin();
        $catatan_vitamin->id_vitamin = $request->id_vitamin;
        $catatan_vitamin->jenis_vitamin = $request->jenis_vitamin;
        $catatan_vitamin->dosis = $request->dosis;
        $catatan_vitamin->jumlah = $request->jumlah;
        $catatan_vitamin->waktu = $request->waktu;
        $catatan_vitamin->save();

        // Kurangi stok vitamin
        $vitamin->stok_vitamin -= $request->jumlah;
        $vitamin->save();

        return redirect()->route('catatan_vitamin.index')->with('Sukses', 'Berhasil Tambah Catatan dan Kurangi Stok Vitamin');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CatatanVitamin $catatan_vitamin)
    {
        $vitamin = Vitamin::all();
        $title = 'Edit Catatan Pemberian Vitamin';
        return view('catatan_vitamin.edit', compact('vitamin', 'catatan_vitamin', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CatatanVitamin $catatan_vitamin)
    {
        $request->validate([
            'id_vitamin' => 'required',
            'jenis_vitamin' => 'required|string',
            'dosis' => 'required|string',
            'jumlah' => 'required|numeric',
            'waktu' => 'required|date',
        ]);

        // Kembalikan stok lama
        $vitaminLama = Vitamin::find($catatan_vitamin->id_vitamin);
        if ($vitaminLama) {
            $vitaminLama->stok_vitamin += $catatan_vitamin->jumlah;
            $vitaminLama->save();
        }

        // Kurangi dengan jumlah baru
        $vitaminBaru = Vitamin::findOrFail($request->id_vitamin);
        if ($vitaminBaru->stok_vitamin < $request->jumlah) {
            // Kembalikan stok lama sebelum redirect error
            if ($vitaminLama) {
                $vitaminLama->stok_vitamin -= $catatan_vitamin->jumlah;
                $vitaminLama->save();
            }
            return redirect()->back()->with('error', 'Stok vitamin tidak mencukupi.');
        }
        $vitaminBaru->stok_vitamin -= $request->jumlah;
        $vitaminBaru->save();

        $update = [
            'id_vitamin' => $request->id_vitamin,
            'jenis_vitamin' => $request->jenis_vitamin,
            'dosis' => $request->dosis,
            'jumlah' => $request->jumlah,
            'waktu' => $request->waktu,
        ];

        $catatan_vitamin->update($update);

        return redirect()->route('catatan_vitamin.index')->with('Sukses', 'Berhasil Edit Catatan Pemberian Vitamin');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $catatan = CatatanVitamin::findOrFail($id);

        // Kembalikan stok vitamin
        $vitamin = Vitamin::find($catatan->id_vitamin);
        if ($vitamin) {
            $vitamin->stok_vitamin += $catatan->jumlah;
            $vitamin->save();
        }

        // Hapus catatan
        $catatan->delete();

        return redirect()->back()->with('Sukses', 'Berhasil Hapus Catatan dan Kembalikan Stok Vitamin');
    }
}
