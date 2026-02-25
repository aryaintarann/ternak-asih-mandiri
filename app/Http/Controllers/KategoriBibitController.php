<?php

namespace App\Http\Controllers;

use App\Models\KategoriBibit;
use Illuminate\Http\Request;

class KategoriBibitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Jenis Bibit Ayam';
        $kategori_bibit = KategoriBibit::all();
        return view('kategori_bibit.index', compact('kategori_bibit', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Jenis Bibit Ayam';
        return view('kategori_bibit.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_bibit' => 'required'
        ]);
        KategoriBibit::create($request->all());
        return redirect()->route('kategori_bibit.index')->with('Sukses', 'Berhasil Menambahkan Jenis Bibit Ayam Baru');
    }

    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriBibit $kategori_bibit)
    {
        $title = 'Edit Jenis Bibit Ayam';
        return view('kategori_bibit.edit', compact('kategori_bibit', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriBibit $kategori_bibit)
    {
        $update = [
            'nama_kategori_bibit' => $request->nama_kategori_bibit
        ];
        $kategori_bibit->update($update);
        return redirect()->route('kategori_bibit.index')->with('Sukses', 'Berhasil Edit Jenis Bibit Ayam');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriBibit $kategori_bibit)
    {
        $kategori_bibit->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Jenis Bibit Ayam');
    }
}
