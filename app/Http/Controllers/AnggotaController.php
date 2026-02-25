<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Cabang;
use App\Models\Ranting;
use App\Models\KategoriAnggota;
use App\Models\Pusat;
use App\Models\Daerah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Anggota';

        // Mendapatkan ID user yang sedang login
        $loggedInUserId = auth()->user()->id;

        // Cek apakah user yang login adalah admin (ID 1)
        if ($loggedInUserId == 1) {
            // Jika admin, dapatkan semua data anggota
            $anggota = DB::table('users')
                ->join('kategori_anggota', 'users.id_kategori_anggota', 'kategori_anggota.id_kategori_anggota')
                ->get();
        } else {
            // Jika bukan admin, hanya dapat melihat data dirinya sendiri
            $anggota = DB::table('users')
                ->join('kategori_anggota', 'users.id_kategori_anggota', 'kategori_anggota.id_kategori_anggota')
                ->where('users.id', $loggedInUserId)
                ->get();
        }

        return view('anggota.index', compact('title', 'anggota'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori_anggota = KategoriAnggota::all();
        $title = 'Tambah Data Anggota';
        $pusat = Pusat::all();
        $daerah = Daerah::all();
        $cabang = Cabang::all();
        $ranting = Ranting::all();
        return view('anggota.create', compact('title', 'ranting', 'pusat', 'daerah', 'cabang', 'kategori_anggota'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required|confirmed|min:8',
            
        ]);

        $foto = $request->file('foto');
        $namafoto = 'Foto' . date('Ymdhis') . '.' . $request->file('foto')->getClientOriginalExtension();
        $foto->move('file/foto/', $namafoto);

        $kategori = DB::table('kategori_anggota')->where('id_kategori_anggota', $request->id_kategori_anggota)->first();
        $data = new User();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->password = Hash::make($request->password);
        $data->no_hp = $request->no_hp;
        $data->instagram = $request->instagram;
        $data->whatsapp = $request->whatsapp;
        $data->facebook = $request->facebook;
        $data->alamat = $request->alamat;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->tempat_lahir = $request->tempat_lahir;
        $data->pekerjaan = $request->pekerjaan == "Lainnya" ? $request->pekerjaan_lainnya : $request->pekerjaan;
        $data->id_kategori_anggota = $request->id_kategori_anggota;
        $data->status = 'Verifikasi';
        $data->nik = $request->nik;
        $data->jabatan = $request->jabatan;
        $data->id_pusat = $request->id_pusat;
        $data->id_daerah = $request->id_daerah;
        $data->id_cabang = $request->id_cabang;
        $data->id_ranting = $request->id_ranting;
        $data->foto = $namafoto;

        $data->save();
        return redirect()->route('anggota.index')->with('Sukses', 'Berhasil Tambah Anggota Baru');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $anggota = DB::table('users')
            ->join('kategori_anggota', 'users.id_kategori_anggota', 'kategori_anggota.id_kategori_anggota')
            ->join('pusat', 'users.id_pusat', 'pusat.id_pusat')
            ->join('daerah', 'users.id_daerah', 'daerah.id_daerah')
            ->join('cabang', 'users.id_cabang', 'cabang.id_cabang')
            ->join('ranting', 'users.id_ranting', 'ranting.id_ranting')
            ->where('users.id', $id)
            ->first();

        $title = 'Detail Data';
        
        if ($anggota) {
            $no_hp = $anggota->no_hp;
            return view('anggota.show', compact('title', 'anggota'));
        } else {
            return view('error.index', compact('title', 'anggota'));
        }
        return view('anggota.show', compact('title', 'anggota'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kategori_anggota = KategoriAnggota::all();
        $anggota = User::find($id);
        $pusat = Pusat::all();
        $daerah = Daerah::all();
        $cabang = Cabang::all();
        $ranting = Ranting::all();
        $title = 'Edit Anggota';
        return view('anggota.edit', compact('pusat', 'cabang', 'daerah', 'ranting', 'anggota', 'title', 'kategori_anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = User::findorfail($id);
        $namafoto = $data->foto;
        $kategori = DB::table('kategori_anggota')->where('id_kategori_anggota', $request->id_kategori_anggota)->first();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->no_hp = $request->no_hp;
        $data->instagram = $request->instagram;
        $data->whatsapp = $request->whatsapp;
        $data->facebook = $request->facebook;
        $data->alamat = $request->alamat;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->tempat_lahir = $request->tempat_lahir;
        $data->pekerjaan = ($request->pekerjaan == 'Lainnya') ? $request->pekerjaan_lainnya : $request->pekerjaan;
        $data->id_kategori_anggota = $request->id_kategori_anggota;
        $data->status = $data->status;
        $data->nik = $request->nik;
        $data->jabatan = $request->jabatan;
        $data->id_pusat = $request->id_pusat;
        $data->id_daerah = $request->id_daerah;
        $data->id_cabang = $request->id_cabang;
        $data->id_ranting = $request->id_ranting;
        $data->foto = $namafoto;

        if ($request->password != "") {
            $data->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namafoto = $foto->getClientOriginalName(); // atau sesuaikan dengan kebutuhan
            $foto->move(public_path('file/foto/'), $namafoto);
            $data->foto = $namafoto;
        }

        $data->save();
        return redirect()->route('anggota.index')->with('Sukses', 'Berhasil Edit Data Anggota');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $anggota = User::find($id);
        $anggota->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Anggota');
    }

    public function print($id)
    {
        $anggota = DB::table('users')
            ->join('kategori_anggota', 'users.id_kategori_anggota', 'kategori_anggota.id_kategori_anggota')
            ->join('daerah', 'users.id_daerah', 'daerah.id_daerah')
            ->join('cabang', 'users.id_cabang', 'cabang.id_cabang')
            ->join('ranting', 'users.id_ranting', 'ranting.id_ranting')
            ->where('users.id', $id)
            ->first();
        return view('anggota.cetak-kartu', compact('anggota'));
    }
}
