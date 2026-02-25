<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PemasukanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Pendapatan';
        $pemasukan = Pemasukan::all();
        return view('pemasukan.index', compact('pemasukan', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Pendapatan';
        return view('pemasukan.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'keterangan_pemasukan' => 'required',
            'nominal_pemasukan' => 'required',
            'tanggal_pemasukan' => 'required',
            'bukti_pemasukan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $namafilebukti = null;
        if ($request->hasFile('bukti_pemasukan')) {
            $file = $request->file('bukti_pemasukan');
            $namafilebukti = 'Pemasukan' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/pemasukan'), $namafilebukti);
        }

        $pemasukan = new Pemasukan();
        $pemasukan->keterangan_pemasukan = $request->keterangan_pemasukan;
        $pemasukan->nominal_pemasukan = $request->nominal_pemasukan;
        $pemasukan->tanggal_pemasukan = $request->tanggal_pemasukan;
        $pemasukan->bukti_pemasukan = $namafilebukti;
        $pemasukan->save();
        return redirect()->route('pemasukan.index')->with('Sukses', 'Berhasil Tambah Pemasukan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemasukan $Pemasukan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemasukan $pemasukan)
    {
        $title = 'Edit Pendapatan';
        return view('pemasukan.edit', compact('pemasukan', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemasukan $pemasukan)
    {
        $namafilebukti = $pemasukan->bukti_pemasukan;
        $update = [
            'keterangan_pemasukan' => $request->keterangan_pemasukan,
            'nominal_pemasukan' => $request->nominal_pemasukan,
            'tanggal_pemasukan' => $request->tanggal_pemasukan,
            'bukti_pemasukan' => $namafilebukti,
        ];
        if ($request->hasFile('bukti_pemasukan')) {
            $file = $request->file('bukti_pemasukan');
            $namafilebukti = 'Pemasukan' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/pemasukan'), $namafilebukti);
            $update['bukti_pemasukan'] = $namafilebukti;
        }
        $pemasukan->update($update);
        return redirect()->route('pemasukan.index')->with('Sukses', 'Berhasil Edit Pendapatan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hapus = Pemasukan::findorfail($id);
        $namafilebukti = $hapus->bukti_pemasukan;
        $file = ('file/pemasukan/').$namafilebukti;
        // cek file:
        if(file_exists($file)){
            @unlink($file);
        }
        // delete data dri database
        $hapus->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Data Pendapatan');
    }
}
