<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdministratorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Admin';
        // Hanya ambil user dengan id_kategori_user = 1 (Admin) atau ID = 1 (Super Admin)
        $admin = DB::table('users')
            ->where('id_kategori_user', 1)
            ->orWhere('id', 1)
            ->get();
        return view('data_admin.index', compact('title', 'admin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Data Admin';
        return view('data_admin.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8',
        ]);

        // Proses foto hanya jika ada file yang diupload
        $namafoto = null;
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $foto = $request->file('foto');
            $namafoto = 'Foto' . date('Ymdhis') . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('file/foto/'), $namafoto);
        }

        $data = new User();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->password = Hash::make($request->password);
        $data->no_hp = $request->no_hp;
        $data->alamat = $request->alamat;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->tempat_lahir = $request->tempat_lahir;
        
        // Set id_kategori_user = 1 untuk Admin
        $data->id_kategori_user = 1;
        $data->foto = $namafoto;

        $data->save();
        return redirect()->route('data_admin.index')->with('Sukses', 'Berhasil Tambah Admin Baru');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $title = 'Edit Data Admin';
        $user = User::findOrFail($id);
        
        // Pastikan yang diedit adalah admin atau super admin (id 1)
        if ($user->id_kategori_user != 1 && $user->id != 1) {
            return redirect()->route('data_admin.index')->with('Error', 'User bukan admin');
        }

        return view('data_admin.edit', compact('title', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = User::findOrFail($id);
        
        // Validasi email unique kecuali untuk user ini sendiri
        $request->validate([
            'email' => 'required|email|unique:users,email,'.$id,
            'name' => 'required',
        ]);

        $namafoto = $data->foto;
        
        $data->name = $request->name;
        $data->email = $request->email;
        $data->no_hp = $request->no_hp;
        $data->alamat = $request->alamat;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->tempat_lahir = $request->tempat_lahir;

        if ($request->password != "") {
            $request->validate([
                'password' => 'confirmed|min:8',
            ]);
            $data->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namafoto = 'Foto' . date('Ymdhis') . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('file/foto/'), $namafoto);
            $data->foto = $namafoto;
        }

        $data->save();
        return redirect()->route('data_admin.index')->with('Sukses', 'Berhasil Edit Data Admin');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Mencegah penghapusan akun sendiri yang sedang login
        if (auth()->user()->id == $id) {
             return redirect()->back()->with('Error', 'Tidak dapat menghapus akun sendiri yang sedang login.');
        }

        // Mencegah penghapusan jika hanya tersisa satu admin
        $adminCount = User::where('id_kategori_user', 1)->orWhere('id', 1)->count();
        if ($adminCount <= 1) {
            return redirect()->back()->with('Error', 'Tidak dapat menghapus admin terakhir. Minimal harus tersisa satu admin di sistem.');
        }

        // Hapus foto jika ada
        if ($user->foto && file_exists(public_path('file/foto/' . $user->foto))) {
            unlink(public_path('file/foto/' . $user->foto));
        }

        $user->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus Admin');
    }
}
