<?php

namespace App\Http\Controllers;

use App\Models\KategoriBibit;
use App\Models\Bibit;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BibitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bibit = DB::table('bibit')
        ->join('kategori_bibit', 'bibit.id_kategori_bibit', 'kategori_bibit.id_kategori_bibit')
        ->get();
        $title = 'Data Bibit Ayam';
        return view('bibit.index', compact('title', 'bibit'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bibit = Bibit::all();
        $kategori_bibit = KategoriBibit::all();
       
        $title = 'Tambah Data Bibit Ayam';
        return view('bibit.create', compact('kategori_bibit', 'bibit', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori_bibit' => 'required',
            'nama_bibit' => 'required',
            'deskripsi_bibit' => 'required',
            'supplier' => 'required',
            'gambar_bibit' => 'required|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $namafile = null;
        if ($request->hasFile('gambar_bibit')) {
            $file = $request->file('gambar_bibit');
            $namafile = 'Bibit Ayam' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/bibit'), $namafile);
        }

        $bibit = new Bibit();
        $bibit->id_kategori_bibit = $request->id_kategori_bibit;
        $bibit->nama_bibit = $request->nama_bibit;
        $bibit->deskripsi_bibit = $request->deskripsi_bibit;
        $bibit->supplier = $request->supplier;
        $bibit->gambar_bibit = $namafile;
        $bibit->biaya_bibit = $request->biaya_bibit;
        $bibit->save();

        // Simpan ke pengeluaran
        Pengeluaran::create([
            'keterangan_pengeluaran' => 'Pengadaan Bibit ' . $request->nama_bibit,
            'nominal_pengeluaran' => $request->biaya_bibit,
            'tanggal_pengeluaran' => Carbon::now()->toDateString(),
            'bukti_pengeluaran' => null,
        ]);

        return redirect()->route('bibit.index')->with('Sukses', 'Berhasil Tambah Bibit Ayam');
    }

    /**
     * Display the specified resource.
     */
   

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bibit $bibit)
    {
        $kategori_bibit = KategoriBibit::all();
       
        $title = 'Edit Data Bibit Ayam';
        return view('bibit.edit', compact('kategori_bibit','title','bibit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bibit $bibit)
    {
        $namafile = $bibit->gambar_bibit;

        if ($request->hasFile('gambar_bibit')) {
            $file = $request->file('gambar_bibit');
            $namafile = 'Bibit Ayam' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/bibit'), $namafile);
        }

        $update = [
            'id_kategori_bibit' => $request->id_kategori_bibit,
            'nama_bibit' => $request->nama_bibit,
            'deskripsi_bibit' => $request->deskripsi_bibit,
            'supplier' => $request->supplier,
            'gambar_bibit' => $namafile,
            'biaya_bibit' => $request->biaya_bibit,
        ];
        $bibit->update($update);
        return redirect()->route('bibit.index')->with('Sukses', 'Berhasil Edit Data Bibit Ayam');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hapus = Bibit::findorfail($id);
        $namafile = $hapus->gambar_bibit;
        $file = public_path('file/bibit/' . $namafile);
        if (file_exists($file)) {
            @unlink($file);
        }
        $hapus->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Data Bibit Ayam');
    }
}
