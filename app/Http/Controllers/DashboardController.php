<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Servis;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPesanan = Pesanan::count();
        $jumlahProduk = Produk::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahServis = Servis::count();

        return view('admin.dashboard', compact(
            'jumlahPesanan',
            'jumlahProduk',
            'jumlahPelanggan',
            'jumlahServis'
        ));
    }
}
