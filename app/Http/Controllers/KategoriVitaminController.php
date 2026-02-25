<?php

namespace App\Http\Controllers;

use App\Models\KategoriVitamin;
use Illuminate\Http\Request;

class KategoriVitaminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Jenis Vitamin Ayam';
        $kategori_vitamin = KategoriVitamin::all();
        return view('kategori_vitamin.index', compact('kategori_vitamin', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Jenis Vitamin Ayam';
        return view('kategori_vitamin.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_vitamin' => 'required'
        ]);
        KategoriVitamin::create($request->all());
        return redirect()->route('kategori_vitamin.index')->with('Sukses', 'Berhasil Menambahkan Jenis Vitamin Ayam Baru');
    }

    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriVitamin $kategori_vitamin)
    {
        $title = 'Edit Jenis Vitamin Ayam';
        return view('kategori_vitamin.edit', compact('kategori_vitamin', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriVitamin $kategori_vitamin)
    {
        $update = [
            'nama_kategori_vitamin' => $request->nama_kategori_vitamin
        ];
        $kategori_vitamin->update($update);
        return redirect()->route('kategori_vitamin.index')->with('Sukses', 'Berhasil Edit Jenis Vitamin Ayam');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriVitamin $kategori_vitamin)
    {
        $kategori_vitamin->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Jenis Vitamin Ayam');
    }
}
