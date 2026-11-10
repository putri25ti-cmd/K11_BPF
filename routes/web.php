<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ServisController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('pelanggan', PelangganController::class);


Route::resource('produk', ProdukController::class);

Route::resource('pesanan', PesananController::class);

Route::resource('servis', ServisController::class);
