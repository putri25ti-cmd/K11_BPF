<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\AntreanPrioritasController;
use App\Http\Controllers\CekServisController;
use App\Http\Controllers\BookingController;
use App\Models\Produk;

// ==========================================================
// 1. AREA FRONTEND & TAMU
// ==========================================================
Route::get('/', function () {
    $produks = Produk::where('stok', '>', 0)->latest()->take(4)->get();
    return view('frontend.home', compact('produks'));
})->name('home');

Route::get('/katalog', function (Request $request) {
    $filterableColumns = ['kategori'];
    $searchableColumns = ['nama_produk', 'kategori', 'deskripsi'];

    $produks = Produk::filter($request, $filterableColumns)
        ->search($request, $searchableColumns)
        ->latest()
        ->paginate(8)
        ->withQueryString();

    return view('frontend.katalog', compact('produks'));
})->name('katalog');

Route::get('/katalog/{id}', function ($id) {
    $produk = Produk::findOrFail($id);

    $produkTerkait = Produk::where('id', '!=', $produk->id)
        ->when(!empty($produk->kategori), function ($query) use ($produk) {
            $query->where('kategori', $produk->kategori);
        })
        ->latest()
        ->limit(4)
        ->get();

    return view('frontend.produk-detail', compact('produk', 'produkTerkait'));
})->name('katalog.show');

Route::get('/cek-servis', [CekServisController::class, 'index'])->name('cek-servis');
Route::post('/cek-servis', [CekServisController::class, 'store'])->name('cek-servis.store');

// Aksi pelanggan untuk menyetujui atau menolak estimasi biaya
Route::post('/cek-servis/{id}/setuju-biaya', [CekServisController::class, 'setujuBiaya'])->name('cek-servis.setuju-biaya');
Route::post('/cek-servis/{id}/tolak-biaya', [CekServisController::class, 'tolakBiaya'])->name('cek-servis.tolak-biaya');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

// ==========================================================
// 2. AREA TERTUTUP (WAJIB LOGIN)
// ==========================================================
Route::group(['middleware' => ['auth']], function () {

    // Bisa diakses semua user yang sudah login (termasuk Pelanggan)
    Route::get('/booking', [BookingController::class, 'create'])->name('booking');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/pesanan-saya', [BookingController::class, 'riwayat'])->name('pesanan.saya');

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
