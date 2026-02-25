<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class BayarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $data = DB::table('keranjang')->get();
        return view('bayar.index', [
            'title' => 'Invoice',
            'data' => $data
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_user' => 'required',
            'id_produk' => 'required',
            'subtotal' => 'required',
            'jumlah' => 'required',
            'alamat' => 'required'
        ]);
        $invoice = 'INV/' . $request->id_produk . date('y-m-d');
        DB::table('purchase')->insert([
            'id_user' => $request->id_user,
            'id_produk' => $request->id_produk,
            'subtotal' => $request->subtotal,
            'jumlah' => $request->jumlah,
            'alamat' => $request->alamat,
            'bukti_pembayaran' => '',
            'status_pembayaran' => 'menunggu pembayaran',
            'invoice' => $invoice
        ]);
        DB::table('keranjang')
            ->where('id_user', '=', Auth::user()->id)
            ->where('id_produk', '=', $request->id_produk)
            ->delete();

        $stokBarang = DB::table('produk')
            ->where('id_produk', '=', $request->id_produk)
            ->first();
        $stokBarangReady = ($stokBarang->stok_produk - $request->jumlah);
        DB::table('produk')
            ->where('id_produk', '=', $request->id_produk)
            ->update([
                'stok_produk' => $stokBarangReady
            ]);
        return back()->with('bayar', 'Barang Anda akan segera diproses setelah melakukan pembayaran');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $keranjang = DB::table('keranjang')->where('id_user', '=', Auth::user()->id)->count();
        // return view('bayar.index', [
        //     'title' => 'Bayar',
        //     'keranjang' => $keranjang
        // ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
