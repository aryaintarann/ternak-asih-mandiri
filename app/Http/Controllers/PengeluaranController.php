<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Pengeluaran';
        $pengeluaran = Pengeluaran::all();
        return view('pengeluaran.index', compact('pengeluaran', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Pengeluaran';
        return view('pengeluaran.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'keterangan_pengeluaran' => 'required',
            'nominal_pengeluaran' => 'required',
            'tanggal_pengeluaran' => 'required',
            'bukti_pengeluaran' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $namafilebukti = null;
        if ($request->hasFile('bukti_pengeluaran')) {
            $file = $request->file('bukti_pengeluaran');
            $namafilebukti = 'Pengeluaran' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/pengeluaran'), $namafilebukti);
        }

        $pengeluaran = new Pengeluaran();
        $pengeluaran->keterangan_pengeluaran = $request->keterangan_pengeluaran;
        $pengeluaran->nominal_pengeluaran = $request->nominal_pengeluaran;
        $pengeluaran->tanggal_pengeluaran = $request->tanggal_pengeluaran;
        $pengeluaran->bukti_pengeluaran = $namafilebukti;
        $pengeluaran->save();
        return redirect()->route('pengeluaran.index')->with('Sukses', 'Berhasil Tambah Pengeluaran');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengeluaran $pengeluaran)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengeluaran $pengeluaran)
    {
        $title = 'Edit Pengeluaran';
        return view('pengeluaran.edit', compact('pengeluaran', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $namafilebukti = $pengeluaran->bukti_pengeluaran;
        $update = [
            'keterangan_pengeluaran' => $request->keterangan_pengeluaran,
            'nominal_pengeluaran' => $request->nominal_pengeluaran,
            'tanggal_pengeluaran' => $request->tanggal_pengeluaran,
            'bukti_pengeluaran' => $namafilebukti,
        ];
        if ($request->hasFile('bukti_pengeluaran')) {
            $file = $request->file('bukti_pengeluaran');
            $namafilebukti = 'Pengeluaran' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/pengeluaran'), $namafilebukti);
            $update['bukti_pengeluaran'] = $namafilebukti;
        }
        $pengeluaran->update($update);
        return redirect()->route('pengeluaran.index')->with('Sukses', 'Berhasil Edit Pengeluaran');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hapus = Pengeluaran::findorfail($id);
        $namafilebukti = $hapus->bukti_pengeluaran;
        $file = ('file/pengeluaran/').$namafilebukti;
        // cek file:
        if(file_exists($file)){
            @unlink($file);
        }
        // delete data dri database
        $hapus->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Data Pengeluaran');
    }
}
