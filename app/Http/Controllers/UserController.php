<?php

namespace App\Http\Controllers;



use App\Models\KategoriUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data User';

        // Mendapatkan ID user yang sedang login
        $loggedInUserId = auth()->user()->id;

        // Cek apakah user yang login adalah admin (ID 1)
        if ($loggedInUserId == 1) {
            // Jika admin, dapatkan semua data user
            $user = DB::table('users')
                ->join('kategori_user', 'users.id_kategori_user', 'kategori_user.id_kategori_user')
                ->get();
        } else {
            // Jika bukan admin, hanya dapat melihat data dirinya sendiri
            $user = DB::table('users')
                ->join('kategori_user', 'users.id_kategori_user', 'kategori_user.id_kategori_user')
                ->where('users.id', $loggedInUserId)
                ->get();
        }

        return view('user.index', compact('title', 'user'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori_user = KategoriUser::all();
        $title = 'Tambah Data User';
        return view('user.create', compact('title', 'kategori_user'));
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

        // Proses foto hanya jika ada file yang diupload
        $namafoto = null;
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $foto = $request->file('foto');
            $namafoto = 'Foto' . date('Ymdhis') . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('file/foto/'), $namafoto);
        }

        $kategori = DB::table('kategori_user')->where('id_kategori_user', $request->id_kategori_user)->first();
        $data = new User();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->password = Hash::make($request->password);
        $data->no_hp = $request->no_hp;
       
        $data->alamat = $request->alamat;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->tempat_lahir = $request->tempat_lahir;
      
        $data->id_kategori_user = $request->id_kategori_user;
        $data->foto = $namafoto;

        $data->save();
        return redirect()->route('user.index')->with('Sukses', 'Berhasil Tambah User Baru');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = DB::table('users')
            ->join('kategori_user', 'users.id_kategori_user', 'kategori_user.id_kategori_user')
            ->where('users.id', $id)
            ->first();

        $title = 'Detail Data';
        
        if ($user) {
            $no_hp = $user->no_hp;
            return view('user.show', compact('title', 'user'));
        } else {
            return view('error.index', compact('title', 'user'));
        }
        return view('user.show', compact('title', 'user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kategori_user = KategoriUser::all();
        $user = User::find($id);
      
        $title = 'Edit User';
        return view('user.edit', compact('user', 'title', 'kategori_user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = User::findorfail($id);
        $namafoto = $data->foto;
        $kategori = DB::table('kategori_user')->where('id_kategori_user', $request->id_kategori_user)->first();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->no_hp = $request->no_hp;
       
        $data->alamat = $request->alamat;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->tempat_lahir = $request->tempat_lahir;
       
        $data->id_kategori_user = $request->id_kategori_user;
        $data->foto = $namafoto;

        if ($request->password != "") {
            $data->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namafoto = 'Foto' . date('Ymdhis') . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('file/foto/'), $namafoto);
            $data->foto = $namafoto;
        }

        $data->save();
        return redirect()->route('user.index')->with('Sukses', 'Berhasil Edit Data User');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->back()->with('Sukses', 'Berhasil Hapus User');
    }

    public function print($id)
    {
        $user = DB::table('users')
            ->join('kategori_user', 'users.id_kategori_user', 'kategori_user.id_kategori_user')
            
            ->where('users.id', $id)
            ->first();
        return view('user.cetak-kartu', compact('user'));
    }

    public function directResetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:8',
        ], [
            'email.exists' => 'Email tidak ditemukan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('status', 'Password berhasil diubah. Silakan login.');
    }
}
