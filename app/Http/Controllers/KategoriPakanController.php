<?php

namespace App\Http\Controllers;

use App\Models\KategoriPakan;
use Illuminate\Http\Request;

class KategoriPakanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Jenis Pakan Ayam';
        $kategori_pakan = KategoriPakan::all();
        return view('kategori_pakan.index', compact('kategori_pakan', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Jenis Pakan Ayam';
        return view('kategori_pakan.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_pakan' => 'required'
        ]);
        KategoriPakan::create($request->all());
        return redirect()->route('kategori_pakan.index')->with('Sukses', 'Berhasil Menambahkan Jenis Pakan Ayam Baru');
    }

    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriPakan $kategori_pakan)
    {
        $title = 'Edit Jenis Pakan Ayam';
        return view('kategori_pakan.edit', compact('kategori_pakan', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriPakan $kategori_pakan)
    {
        $update = [
            'nama_kategori_pakan' => $request->nama_kategori_pakan
        ];
        $kategori_pakan->update($update);
        return redirect()->route('kategori_pakan.index')->with('Sukses', 'Berhasil Edit Jenis Pakan Ayam');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriPakan $kategori_pakan)
    {
        $kategori_pakan->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Jenis Pakan Ayam');
    }
}
