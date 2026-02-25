<?php

namespace App\Http\Controllers;

use App\Models\KategoriVitamin;
use App\Models\Pengeluaran;
use App\Models\Vitamin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VitaminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vitamin = DB::table('vitamin')
        ->join('kategori_vitamin', 'vitamin.id_kategori_vitamin', 'kategori_vitamin.id_kategori_vitamin')
        ->get();
        $title = 'Data Vitamin';
        return view('vitamin.index', compact('title', 'vitamin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vitamin = Vitamin::all();
        $kategori_vitamin = KategoriVitamin::all();
       
        $title = 'Tambah Data Vitamin';
        return view('vitamin.create', compact('kategori_vitamin', 'vitamin', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori_vitamin' => 'required',
            'nama_vitamin' => 'required',
            'stok_vitamin' => 'required',
            'deskripsi_vitamin' => 'required',
            'supplier' => 'required',
            'biaya_vitamin' => 'required',
            
            
        ]);
        

        $vitamin = new Vitamin();
        $vitamin->id_kategori_vitamin = $request->id_kategori_vitamin;
       
        $vitamin->nama_vitamin = $request->nama_vitamin;
        $vitamin->deskripsi_vitamin = $request->deskripsi_vitamin;
        $vitamin->supplier = $request->supplier;
        $vitamin->stok_vitamin = $request->stok_vitamin;
        $vitamin->biaya_vitamin = $request->biaya_vitamin;
        
        $vitamin->save();

    // Upload bukti pengeluaran jika ada
    $namabukti = null;
    if ($request->hasFile('bukti_pengeluaran') && $request->file('bukti_pengeluaran')->isValid()) {
        $bukti = $request->file('bukti_pengeluaran');
        $namabukti = 'BuktiVitamin' . date('Ymdhis') . '.' . $bukti->getClientOriginalExtension();
        $bukti->move(public_path('file/pengeluaran'), $namabukti);
    }

    // Hitung total biaya dan simpan ke pengeluaran
    $total = $request->stok_vitamin * $request->biaya_vitamin;

    Pengeluaran::create([
        'keterangan_pengeluaran' => 'Pengadaan Vitamin ' . $request->nama_vitamin . ' (jumlah: ' . $request->stok_vitamin . ')',
        'nominal_pengeluaran' => $total,
        'tanggal_pengeluaran' => Carbon::now()->toDateString(),
        'bukti_pengeluaran' => $namabukti,
    ]);
        return redirect()->route('vitamin.index')->with('Sukses', 'Berhasil Tambah Vitamin');
    }

    /**
     * Display the specified resource.
     */
   

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vitamin $vitamin)
    {
        $kategori_vitamin = KategoriVitamin::all();
       
        $title = 'Edit Data Vitamin';
        return view('vitamin.edit', compact('kategori_vitamin','title','vitamin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vitamin $vitamin)
    {
        $namafile = $vitamin->gambar_vitamin;
        $update = [
            'id_kategori_vitamin' => $request->id_kategori_vitamin,
            'nama_vitamin' => $request->nama_vitamin,
            'deskripsi_vitamin' => $request->deskripsi_vitamin,
            'supplier' => $request->supplier,
            'stok_vitamin' => $request->stok_vitamin,
            'biaya_vitamin' => $request->biaya_vitamin,
            
        ];
       
        $vitamin->update($update);
        return redirect()->route('vitamin.index')->with('Sukses', 'Berhasil Edit Data Vitamin');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hapus = Vitamin::findorfail($id);
        
        // delete data dri database
        $hapus->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Data Vitamin');
    }
}
