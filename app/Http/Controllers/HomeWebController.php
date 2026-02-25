<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\FormPertanyaan;
use App\Models\Pengeluaran;
use App\Models\Pemasukan;
use Carbon\Carbon;

class HomeWebController extends Controller
{

    public function index()
    {
        $konf = DB::table('setting')->first();
        $month = date('Y-m');
        $bulan = Carbon::now()->month;
        $hbd = DB::table('users')
            ->where('tanggal_lahir', '<=', $bulan)
            ->orderBy('tanggal_lahir')
            ->get();
        $hbd = User::whereMonth('tanggal_lahir', $bulan)->get();
        $gallery = DB::table('galeri')->get();
        $project = DB::table('project')->get();
        $projectcount = DB::table('project')->count();
        $layanan = DB::table('layanan')->get();
        $layanancount = DB::table('layanan')->count();
        $team = DB::table('users')->get();
        $kutipan = DB::table('kutipan')->get();
        $iventaris = DB::table('iventaris')->get();
        $berita = DB::table('berita')
            ->join('users', 'berita.id', 'users.id')
            ->get();
        $pengurus = DB::table('users')
            ->where('id_kategori_user', '=', '2')
            ->count();
        $anggota = DB::table('users')
            ->where('id_kategori_user', '=', '1')
            ->count();

        return view('welcome', compact('konf', 'bulan', 'kutipan', 'iventaris', 'layanancount', 'projectcount', 'team', 'layanan', 'project', 'gallery', 'berita', 'hbd', 'month', 'pengurus', 'anggota'));
    }

    public function about()
    {
        $dokumen = DB::table('dokumen')->get();
        $team = DB::table('users')->get();
        $layanan = DB::table('layanan')->get();
        $konf = DB::table('setting')->first();

        $pengurus = DB::table('users')
            ->where('id_kategori_user', '=', '2')
            ->count();

        $anggota = DB::table('users')
            ->where('id_kategori_user', '=', '1')
            ->count();

        $layanancount = DB::table('layanan')->count();

        // Count the number of projects where info_project is 'Selesai'
        $projectcount = DB::table('project')
            ->where('info_project', 'Selesai')
            ->count();

        return view('about', compact('konf', 'team', 'dokumen', 'layanan', 'pengurus', 'anggota', 'projectcount', 'layanancount'));
    }

    public function layananx(Request $request)
    {
        $dokumen = DB::table('dokumen')->get();
        $layanan = DB::table('layanan')->get();
        $konf = DB::table('setting')->first();
        return view('layananx', compact('konf', 'layanan', 'dokumen'));
    }

    public function iventarisx(Request $request)
    {
        $dokumen = DB::table('dokumen')->get();
        $iventaris = DB::table('iventaris')->get();
        $konf = DB::table('setting')->first();
        return view('iventarisx', compact('konf', 'iventaris', 'dokumen'));
    }


    public function projectx(Request $request)
    {
        $dokumen = DB::table('dokumen')->get();

        $query = DB::table('project')
            ->join('layanan', 'project.id_layanan', 'layanan.id_layanan')
            ->select('project.*', 'layanan.nama_layanan')
            ->orderBy('project.id_layanan');

        if ($request->has('info_project') && !empty($request->info_project)) {
            $query->where('project.info_project', $request->info_project);
        }

        $projects = $query->get()->groupBy('id_layanan');


        $totalProjects = $projects->flatten()->count();
        $completedProjects = $projects->flatten()->where('info_project', 'Selesai')->count();
        $inProgressProjects = $projects->flatten()->where('info_project', 'Proses')->count();
        $planningProjects = $projects->flatten()->where('info_project', 'Perencanaan')->count();

        $completedPercentage = $totalProjects > 0 ? ($completedProjects / $totalProjects) * 100 : 0;
        $inProgressPercentage = $totalProjects > 0 ? ($inProgressProjects / $totalProjects) * 100 : 0;
        $planningPercentage = $totalProjects > 0 ? ($planningProjects / $totalProjects) * 100 : 0;

        $konf = DB::table('setting')->first();
        return view('projectx', compact('konf', 'projects', 'dokumen', 'completedPercentage', 'inProgressPercentage', 'planningPercentage'));
    }



    public function teamsx(Request $request)
    {
        $anggota = DB::table('users')->get();
        $dokumen = DB::table('dokumen')->get();
        $teams = DB::table('users')->get();
        $konf = DB::table('setting')->first();
        return view('teamsx', compact('konf', 'teams', 'dokumen', 'anggota'));
    }

    public function daftar_iuran(Request $request)
    {
        $anggota = DB::table('users')->get();
        $iuranxx = DB::table('users')
            ->join('iuran', 'users.id', '=', 'iuran.user_id')
            ->get();
        $konf = DB::table('setting')->first();
        return view('daftar_iuran', compact('konf', 'iuranxx', 'anggota'));
    }

    public function kasx(Request $request)
    {
        $dokumen = DB::table('dokumen')->get();
        $teams = DB::table('users')->get();
        $konf = DB::table('setting')->first();
        $title = 'Data Saldo';
        $totalPemasukan = Pemasukan::sum('nominal_pemasukan');
        $totalPengeluaran = Pengeluaran::sum('nominal_pengeluaran');
        $hutang = 0;

        if ($totalPengeluaran > $totalPemasukan) {
            $saldo = 0;
            $hutang = $totalPengeluaran - $totalPemasukan;
        } else {
            $saldo = $totalPemasukan - $totalPengeluaran;
        }

        return view('kasx', compact('saldo', 'title', 'konf', 'dokumen', 'teams', 'hutang'));
    }

    public function beritax(Request $request)
    {
        $dokumen = DB::table('dokumen')->get();
        $berita = DB::table('berita')
            ->join('users', 'berita.id', 'users.id')
            ->get();
        $konf = DB::table('setting')->first();
        $iuranxx = DB::table('users')
            ->join('iuran', 'users.id', '=', 'iuran.user_id')
            ->get();
        return view('beritax', compact('konf', 'berita', 'iuranxx', 'dokumen'));
    }


    public function kontak(Request $request)
    {
        $dokumen = DB::table('dokumen')->get();
        $form_pertanyaan = DB::table('form_pertanyaan');
        $konf = DB::table('setting')->first();
        return view('kontak', compact('konf', 'form_pertanyaan', 'dokumen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'subjek' => 'required',
            'pesan' => 'required'
        ]);

        $form_pertanyaan = new FormPertanyaan();
        $form_pertanyaan->nama = $request->nama;
        $form_pertanyaan->email = $request->email;
        $form_pertanyaan->subjek = $request->subjek;
        $form_pertanyaan->pesan = $request->pesan;
        $form_pertanyaan->save();
        return redirect('kontak')->with('Sukses', 'Pesan Berhasil Terkirim !!');
    }

    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }

    public function lihatberita($slug)
    {
        $konf = DB::table('setting')->first();
        $news = DB::table('berita')
            ->join('users', 'berita.id', 'users.id')
            ->where('slug_berita', $slug)
            ->first();
        $berita = DB::table('berita')
            ->join('users', 'berita.id', 'users.id')
            ->get();
        $dokumen = DB::table('dokumen')->get();
        return view('lihat-berita', compact('news', 'konf', 'berita', 'dokumen'));
    }
}
