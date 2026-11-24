<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\AntreanPrioritasController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin/dashboard');})->name('dashboard');


Route::resource('pelanggan', PelangganController::class);


Route::resource('produk', ProdukController::class);

Route::resource('pesanan', PesananController::class);

Route::resource('servis', ServisController::class);

Route::resource('antrean-prioritas', AntreanPrioritasController::class);

//Bagian tabel servis terima atau tolak
Route::post('/antrean-prioritas/servis/{servisId}/terima', [AntreanPrioritasController::class, 'terima'])
    ->name('antrean-prioritas.terima');
Route::post('/antrean-prioritas/servis/{servisId}/tolak', [AntreanPrioritasController::class, 'tolak'])
    ->name('antrean-prioritas.tolak');

    // Bagian tabel antrean prioritas selesai
Route::post('/antrean-prioritas/{id}/selesai', [AntreanPrioritasController::class, 'selesai'])
    ->name('antrean-prioritas.selesai');
Route::post('/antrean-prioritas/{id}/selesai', [AntreanPrioritasController::class, 'selesai'])
    ->name('antrean-prioritas.selesai');

    // Bagian tabel servis update status pembayaran
Route::put('/servis/{id}/update-status-pembayaran', [ServisController::class, 'updateStatusPembayaran'])
    ->name('servis.update-status-pembayaran');

Route::post('/servis/{id}/tandai-selesai', [ServisController::class, 'tandaiSelesai'])
    ->name('servis.tandai-selesai');


// Halaman Beranda
Route::get('/', function () {
    return view('frontend.home');
})->name('home');

// Halaman Katalog (15 Card)
Route::get('/katalog', function () {
    return view('frontend.katalog');
})->name('katalog');

// Halaman Cek Servis (Pengecekan Status + Riwayat Pengajuan + Form Pengajuan)
Route::get('/cek-servis', function () {
    return view('frontend.cek-servis');
})->name('cek-servis');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
