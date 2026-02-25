<?php

namespace App\Http\Controllers;


use App\Models\Kandang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KandangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kandang = DB::table('kandang')
        ->get();
        $title = 'Data Kandang Ayam';
        return view('kandang.index', compact('title', 'kandang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kandang = Kandang::all();
       
       
        $title = 'Tambah Data Kandang Ayam';
        return view('kandang.create', compact( 'kandang', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kandang' => 'required',
            'lokasi_kandang' => 'required',
            'kapasitas_kandang' => 'required',
            'kondisi_kandang' => 'required',
            'gambar_kandang' => 'required|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $namafile = null;
        if ($request->hasFile('gambar_kandang')) {
            $file = $request->file('gambar_kandang');
            $namafile = 'Kandang Ayam' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/kandang'), $namafile);
        }

        $kandang = new Kandang();
        $kandang->nama_kandang = $request->nama_kandang;
        $kandang->lokasi_kandang = $request->lokasi_kandang;
        $kandang->kapasitas_kandang = $request->kapasitas_kandang;
        $kandang->gambar_kandang = $namafile;
        $kandang->kondisi_kandang = $request->kondisi_kandang;
        $kandang->save();
        return redirect()->route('kandang.index')->with('Sukses', 'Berhasil Tambah Kandang Ayam');
    }

    /**
     * Display the specified resource.
     */
   

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kandang $kandang)
    {
       
        $title = 'Edit Data Kandang Ayam';
        return view('kandang.edit', compact('title','kandang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kandang $kandang)
    {
        $namafile = $kandang->gambar_kandang;

        if ($request->hasFile('gambar_kandang')) {
            $file = $request->file('gambar_kandang');
            $namafile = 'Kandang Ayam' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/kandang'), $namafile);
        }

        $update = [
            'nama_kandang' => $request->nama_kandang,
            'lokasi_kandang' => $request->lokasi_kandang,
            'kapasitas_kandang' => $request->kapasitas_kandang,
            'gambar_kandang' => $namafile,
            'kondisi_kandang' => $request->kondisi_kandang,
        ];
        $kandang->update($update);
        return redirect()->route('kandang.index')->with('Sukses', 'Berhasil Edit Data Kandang Ayam');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hapus = Kandang::findorfail($id);
        $namafile = $hapus->gambar_kandang;
        $file = public_path('file/kandang/' . $namafile);
        if (file_exists($file)) {
            @unlink($file);
        }
        $hapus->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Data Kandang Ayam');
    }
}
