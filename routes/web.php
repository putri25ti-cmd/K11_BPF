<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ServisController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin/dashboard');})->name('dashboard');


Route::resource('pelanggan', PelangganController::class);


Route::resource('produk', ProdukController::class);

Route::resource('pesanan', PesananController::class);

Route::resource('servis', ServisController::class);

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
