<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengadaanStok;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $title = 'Data Pengajuan Stok';

        if (!($user->id == 1 || $user->id_kategori_user == 5)) {
            abort(403, 'Unauthorized');
        }

        $pengadaan = PengadaanStok::with('user')->where('status', 'pending')->get();

        return view('pengadaan.index', compact('pengadaan', 'title'));
    }

    public function approve($id)
    {
        $user = Auth::user();

        if (!($user->id == 1 || $user->id_kategori_user == 5)) {
            abort(403, 'Unauthorized');
        }

        $pengadaan = PengadaanStok::findOrFail($id);

        if ($pengadaan->status != 'pending') {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        DB::beginTransaction();

        try {
            $jumlah = $pengadaan->jumlah;
            $itemId = $pengadaan->item_id;
            $nominal_pengeluaran = 0;
            $keterangan = '';

            if ($pengadaan->jenis == 'pakan') {
                $pakan = DB::table('pakan')->where('id_pakan', $itemId)->first();
                if (!$pakan) {
                    throw new \Exception("Pakan tidak ditemukan.");
                }

                DB::table('pakan')->where('id_pakan', $itemId)->increment('stok_pakan', $jumlah);
                $nominal_pengeluaran = $pakan->biaya_pakan * $jumlah;
                $keterangan = "Pengadaan Pakan: {$pakan->nama_pakan} (jumlah: $jumlah)";
            } elseif ($pengadaan->jenis == 'vitamin') {
                $vitamin = DB::table('vitamin')->where('id_vitamin', $itemId)->first();
                if (!$vitamin) {
                    throw new \Exception("Vitamin tidak ditemukan.");
                }

                DB::table('vitamin')->where('id_vitamin', $itemId)->increment('stok_vitamin', $jumlah);
                $nominal_pengeluaran = $vitamin->biaya_vitamin * $jumlah;
                $keterangan = "Pengadaan Vitamin: {$vitamin->nama_vitamin} (jumlah: $jumlah)";
            }

            $bukti = null;
            if ($pengadaan->bukti) {
                // Lokasi asal
                $sourcePath = public_path('file/pengadaan/' . $pengadaan->bukti);
                // Lokasi tujuan
                $destinationPath = public_path('file/pengeluaran/' . $pengadaan->bukti);

                if (file_exists($sourcePath)) {
                    copy($sourcePath, $destinationPath);
                    $bukti = $pengadaan->bukti;
                }
            }

            // Simpan ke pengeluaran
            Pengeluaran::create([
                'keterangan_pengeluaran' => $keterangan,
                'nominal_pengeluaran' => $nominal_pengeluaran,
                'tanggal_pengeluaran' => Carbon::now()->toDateString(),
                'bukti_pengeluaran' => $bukti,
            ]);

            $pengadaan->update(['status' => 'done']);

            DB::commit();
            return redirect()->route('pengadaan.index')->with('success', 'Pengadaan disetujui dan stok & pengeluaran diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $user = Auth::user();

        // Validasi role user
        if ($user->id_kategori_user != 4) {
            abort(403, 'Unauthorized');
        }

        $jenis = $request->query('jenis');

        // Validasi jenis
        if (!in_array($jenis, ['pakan', 'vitamin'])) {
            abort(400, 'Jenis tidak valid');
        }

        if ($jenis === 'pakan') {

            // Ambil hanya pakan dengan stok <= 25
            $items = DB::table('pakan')
                ->where('stok_pakan', '<=', 25)
                ->select('id_pakan as id', 'nama_pakan as nama')
                ->get();

            // Jika tidak ada stok menipis
            if ($items->isEmpty()) {
                return redirect()->back()
                    ->with('error', 'Stok pakan masih mencukupi.');
            }
        } else {

            $items = DB::table('vitamin')
                ->select('id_vitamin as id', 'nama_vitamin as nama')
                ->get();
        }

        return view('pengadaan.create', compact('jenis', 'items'));
    }


    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->id_kategori_user != 4) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'jenis' => 'required|in:pakan,vitamin',
            'item_id' => 'required|integer',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'bukti' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Validasi apakah item benar-benar ada
        $exists = false;
        if ($request->jenis === 'pakan') {
            $exists = DB::table('pakan')->where('id_pakan', $request->item_id)->exists();
        } else {
            $exists = DB::table('vitamin')->where('id_vitamin', $request->item_id)->exists();
        }

        if (!$exists) {
            return back()->with('error', 'Item yang dipilih tidak ditemukan.');
        }

        $namafilebukti = null;
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $namafilebukti = 'Pengadaan' . date('Ymdhis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('file/pengadaan'), $namafilebukti);
        }

        PengadaanStok::create([
            'user_id' => $user->id,
            'jenis' => $request->jenis,
            'item_id' => $request->item_id,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'status' => 'pending',
            'bukti' => $namafilebukti,
        ]);

        return redirect()->route('dashboard.index')->with('success', 'Pengajuan berhasil dikirim');
    }
}
