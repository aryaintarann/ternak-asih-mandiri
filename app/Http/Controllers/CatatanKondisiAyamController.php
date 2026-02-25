<?php

namespace App\Http\Controllers;

use App\Models\CatatanKondisiAyam;
use App\Models\Kandang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatatanKondisiAyamController extends Controller
{
    public function index()
    {
        $catatan_kondisi = DB::table('catatan_kondisi_ayam')
            ->join('kandang', 'catatan_kondisi_ayam.id_kandang', '=', 'kandang.id_kandang')
            ->select('catatan_kondisi_ayam.*', 'kandang.nama_kandang')
            ->get();

        $title = 'Data Catatan Kondisi Ayam';
        return view('catatan_kondisi.index', compact('title', 'catatan_kondisi'));
    }

    public function create()
    {
        $kandang = Kandang::all();
        $title = 'Tambah Catatan Kondisi Ayam';
        return view('catatan_kondisi.create', compact('kandang', 'title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kandang' => 'required',
            'kesehatan' => 'required|string',
            'pertumbuhan' => 'required|string',
            'jumlah_kematian' => 'required|integer|min:0',
            'waktu' => 'required|date',
        ]);

        CatatanKondisiAyam::create($request->all());

        return redirect()->route('catatan_kondisi.index')->with('Sukses', 'Berhasil Tambah Catatan Kondisi Ayam');
    }

    public function edit(CatatanKondisiAyam $catatan_kondisi)
    {
        $kandang = Kandang::all();
        $title = 'Edit Catatan Kondisi Ayam';
        return view('catatan_kondisi.edit', compact('catatan_kondisi', 'kandang', 'title'));
    }

    public function update(Request $request, CatatanKondisiAyam $catatan_kondisi)
    {
        $request->validate([
            'id_kandang' => 'required',
            'kesehatan' => 'required|string',
            'pertumbuhan' => 'required|string',
            'jumlah_kematian' => 'required|integer|min:0',
            'waktu' => 'required|date',
        ]);

        $catatan_kondisi->update($request->all());

        return redirect()->route('catatan_kondisi.index')->with('Sukses', 'Berhasil Edit Catatan Kondisi Ayam');
    }

    public function destroy($id)
    {
        $hapus = CatatanKondisiAyam::findOrFail($id);
        $hapus->delete();

        return redirect()->back()->with('Sukses', 'Berhasil Hapus Catatan Kondisi Ayam');
    }
}

