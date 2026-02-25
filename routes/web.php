<?php

use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\KategoriAnggotaController;
use App\Http\Controllers\AnggotaController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController;

use App\Http\Controllers\UlangTahunController;
use App\Http\Controllers\HomeWebController;
use App\Http\Controllers\IuranController;
use App\Http\Controllers\KategoriIuranController;
use App\Http\Controllers\BayarController;
use App\Http\Controllers\BibitController;
use App\Http\Controllers\CatatanKondisiAyamController;
use App\Http\Controllers\CatatanPakanController;
use App\Http\Controllers\CatatanVitaminController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\KandangController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\SaldoController;

use App\Http\Controllers\KategoriBibitController;
use App\Http\Controllers\KategoriPakanController;
use App\Http\Controllers\KategoriUserController;
use App\Http\Controllers\KategoriVitaminController;
use App\Http\Controllers\PakanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VitaminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard.index');
    Route::post('image-upload', [SettingController::class, 'storeImage'])->name('image.upload');
    Route::resource('setting', SettingController::class);
    Route::resource('kategori_anggota', KategoriAnggotaController::class);
    Route::resource('kategori_user', KategoriUserController::class);
    Route::resource('anggota', AnggotaController::class);
    Route::resource('user', UserController::class);


    Route::resource('bibit', BibitController::class);
    Route::resource('pakan', PakanController::class);
    Route::resource('vitamin', VitaminController::class);
    Route::resource('kandang', KandangController::class);

    Route::resource('iuran', IuranController::class);
    Route::resource('kategori_iuran', KategoriIuranController::class);

    Route::resource('kategori_bibit', KategoriBibitController::class);
    Route::resource('kategori_pakan', KategoriPakanController::class);
    Route::resource('kategori_vitamin', KategoriVitaminController::class);
    Route::get('bayar/{id}', [IuranController::class, 'bayar']);
    Route::get('pembayaran/{id}', [IuranController::class, 'pembayaran']);
    Route::resource('bayar', BayarController::class);

    Route::get('verifikasi/{id}', [IuranController::class, 'verifikasi']);
    Route::resource('dashboard', dashboardController::class);
    Route::resource('pemasukan', PemasukanController::class);
    Route::resource('pengeluaran', PengeluaranController::class);

    Route::get('saldo', [SaldoController::class, 'hitungSaldo']);

    Route::resource('data_admin', AdministratorController::class);

    Route::get('user/cetak-kartu/{id}', [UserController::class, 'print']);
    Route::get('ulang_tahun', [UlangTahunController::class, 'ultah']);
    Route::resource('catatan', CatatanPakanController::class);
    Route::resource('catatan_vitamin', CatatanVitaminController::class);
    Route::resource('catatan_kondisi', CatatanKondisiAyamController::class);

    Route::get('/laporan/export/excel', [SaldoController::class, 'exportExcel'])->name('laporan.export.excel');
    Route::get('/laporan/export/pdf', [SaldoController::class, 'exportPDF'])->name('laporan.export.pdf');

    Route::get('/pengadaan/create', [PengadaanController::class, 'create'])->name('pengadaan.create');
    Route::post('/pengadaan/store', [PengadaanController::class, 'store'])->name('pengadaan.store');
    Route::get('/pengadaan/daftar', [PengadaanController::class, 'index'])->name('pengadaan.index');
    Route::post('/pengadaan/setujui/{id}', [PengadaanController::class, 'approve'])->name('pengadaan.approve');

    Route::get('/tentang-sistem', [App\Http\Controllers\SettingController::class, 'about'])->name('setting.about');

});
