
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\StatusCucianController;


// ========================================
// HALAMAN PUBLIK / PELANGGAN
// TIDAK WAJIB LOGIN
// ========================================

Route::get('/', [BerandaController::class, 'index'])
    ->name('public.beranda');

 // CEK STATUS CUCIAN PELANGGAN
Route::get('/cek-status', [StatusCucianController::class, 'index'])
    ->name('public.cek-status');

Route::post('/cek-status', [StatusCucianController::class, 'cek'])
    ->name('public.cek-status.cek');


// ========================================
// HALAMAN LOGIN
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


// ========================================
// HALAMAN ADMIN (WAJIB LOGIN)
// ========================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ========================================
    // CRUD PELANGGAN
    // ========================================

    Route::get('/pelanggan/cetak-pdf', [PelangganController::class, 'cetakPdf'])
        ->name('pelanggan.pdf');

    Route::get('/pelanggan', [PelangganController::class, 'index'])
        ->name('pelanggan.index');

    Route::get('/pelanggan/create', [PelangganController::class, 'create'])
        ->name('pelanggan.create');

    Route::post('/pelanggan', [PelangganController::class, 'store'])
        ->name('pelanggan.store');

    Route::get('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])
        ->name('pelanggan.edit');

    Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])
        ->name('pelanggan.update');

    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
        ->name('pelanggan.destroy');


    // ========================================
    // CRUD LAYANAN
    // ========================================

    Route::get('/layanan', [LayananController::class, 'index'])
        ->name('layanan.index');

    Route::get('/layanan/create', [LayananController::class, 'create'])
        ->name('layanan.create');

    Route::post('/layanan', [LayananController::class, 'store'])
        ->name('layanan.store');

    Route::get('/layanan/{layanan}/edit', [LayananController::class, 'edit'])
        ->name('layanan.edit');

    Route::put('/layanan/{layanan}', [LayananController::class, 'update'])
        ->name('layanan.update');

    Route::delete('/layanan/{layanan}', [LayananController::class, 'destroy'])
        ->name('layanan.destroy');


    // ========================================
    // TRANSAKSI
    // ========================================

    Route::resource('transaksi', TransaksiController::class);


    // ========================================
    // PEMBAYARAN
    // ========================================

    Route::resource('pembayaran', PembayaranController::class);


    // ========================================
    // LAPORAN
    // ========================================

    Route::get('/laporan', function () {
        return view('laporan.index');
    })->name('laporan.index');

    Route::get('/laporan/transaksi', [LaporanController::class, 'transaksi'])
        ->name('laporan.transaksi');

    Route::get('/laporan/transaksi/cetak', [LaporanController::class, 'cetakTransaksi'])
        ->name('laporan.transaksi.cetak');


    // ========================================
    // PENGATURAN
    // ========================================

    Route::get('/pengaturan', [PengaturanController::class, 'index'])
        ->name('pengaturan.index');

    Route::put('/pengaturan', [PengaturanController::class, 'update'])
        ->name('pengaturan.update');

   

});
