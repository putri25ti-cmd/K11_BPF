<?php

namespace App\Http\Controllers;

use App\Models\AntreanPrioritas;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Servis;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlah_pesanan          = Pesanan::count();
        $jumlah_produk           = Produk::count();
        $jumlah_pelanggan        = Pelanggan::count();
        $jumlah_pengajuan_servis = Servis::where('status_servis', 'Menunggu Konfirmasi')->count();
        $jumlah_servis           = AntreanPrioritas::where('status_prioritas', '!=', 'Selesai')->count();

        // Hanya mengambil data pelanggan yang statusnya 'Aktif' beserta relasi user-nya
        $active_users = Pelanggan::with('user')
            ->where('status', 'Aktif')
            ->orderBy('id')
            ->get()
            ->map(function ($p) {
                return [
                    'nama'   => $p->user->name ?? 'Pelanggan',
                    'email'  => $p->user->email ?? '',
                    'peran'  => ucfirst(strtolower($p->user->role ?? 'Pelanggan')),
                    'status' => $p->status,
                ];
            });

        return view('admin.dashboard', compact(
            'jumlah_pesanan',
            'jumlah_produk',
            'jumlah_pelanggan',
            'jumlah_pengajuan_servis',
            'jumlah_servis',
            'active_users'
        ));
    }
}
