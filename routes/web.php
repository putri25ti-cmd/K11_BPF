<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\AntreanPrioritasController;
use App\Http\Controllers\CekServisController;

// ==========================================================
// 1. AREA FRONTEND & TAMU
// ==========================================================
Route::get('/', function () {
    return view('frontend.home');
})->name('home');

Route::get('/katalog', function () {
    return view('frontend.katalog');
})->name('katalog');

Route::get('/cek-servis', [CekServisController::class, 'index'])->name('cek-servis');
Route::post('/cek-servis', [CekServisController::class, 'store'])->name('cek-servis.store');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

// Aksi pelanggan untuk menyetujui atau menolak estimasi biaya
Route::post('/cek-servis/{id}/setuju-biaya', [CekServisController::class, 'setujuBiaya'])->name('cek-servis.setuju-biaya');
Route::post('/cek-servis/{id}/tolak-biaya', [CekServisController::class, 'tolakBiaya'])->name('cek-servis.tolak-biaya');


// ==========================================================
// 2. AREA TERTUTUP (WAJIB LOGIN)
// ==========================================================
Route::group(['middleware' => ['auth']], function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Dashboard & Tabel Pelanggan (Karyawan dan Teknisi)
    Route::group(['middleware' => ['checkrole:karyawan,teknisi']], function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('pelanggan', PelangganController::class);
    });

    // ------------------------------------------------------
    // KHUSUS KARYAWAN
    // ------------------------------------------------------
    Route::group(['middleware' => ['checkrole:karyawan']], function () {
        Route::resource('produk', ProdukController::class);
        Route::resource('pesanan', PesananController::class);
    });

    // ------------------------------------------------------
    // KHUSUS TEKNISI
    // ------------------------------------------------------
    Route::group(['middleware' => ['checkrole:teknisi']], function () {
        Route::post('/antrean-prioritas/terima/{servisId}', [AntreanPrioritasController::class, 'terima'])->name('antrean-prioritas.terima');
        Route::post('/antrean-prioritas/tolak/{servisId}', [AntreanPrioritasController::class, 'tolak'])->name('antrean-prioritas.tolak');
        Route::put('/antrean-prioritas/{id}/estimasi-biaya', [AntreanPrioritasController::class, 'updateEstimasiBiaya'])->name('antrean-prioritas.update-estimasi');
        Route::post('/antrean-prioritas/{id}/selesai', [AntreanPrioritasController::class, 'selesai'])->name('antrean-prioritas.selesai');
        Route::resource('antrean-prioritas', AntreanPrioritasController::class);

        Route::put('/servis/{id}/update-status-pembayaran', [ServisController::class, 'updateStatusPembayaran'])->name('servis.update-status-pembayaran');
        Route::post('/servis/{id}/tandai-selesai', [ServisController::class, 'tandaiSelesai'])->name('servis.tandai-selesai');
        Route::resource('servis', ServisController::class);
    });
});
