<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Servis;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlah_pesanan   = Pesanan::count();
        $jumlah_produk    = Produk::count();
        $jumlah_pelanggan = Pelanggan::count();
        $jumlah_servis    = Servis::whereIn('status_servis', [
            'Menunggu Konfirmasi',
            'Antre Prioritas',
            'Sedang Dikerjakan',
            'Siap Diambil',
        ])->count();

        return view('admin.dashboard', compact(
            'jumlah_pesanan',
            'jumlah_produk',
            'jumlah_pelanggan',
            'jumlah_servis'
        ));
    }
}

