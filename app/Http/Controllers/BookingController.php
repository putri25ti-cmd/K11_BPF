<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Produk; // Pelanggan model bisa dihapus jika tidak memanggil query Pelanggan langsung
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; // WAJIB DITAMBAHKAN untuk mengecek user yang login

class BookingController extends Controller
{
    public function create()
    {
        $produks = Produk::where('stok', '>', 0)->get();

        return view('frontend.booking', compact('produks'));
    }

    public function store(Request $request)
    {
        // 1. Validasi disederhanakan (Hapus validasi nama dan whatsapp)
        $request->validate([
            'produk_id'      => 'required',
            'jumlah'         => 'required|integer|min:1',
            'total_harga'    => 'required|numeric|min:0',
        ]);

        // 2. Ambil data pelanggan dari user yang sedang login
        $pelanggan = Auth::user()->pelanggan;

        // Jaga-jaga jika relasi tidak ditemukan
        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Data pelanggan tidak ditemukan pada akun Anda.');
        }

        // 3. Buat Kode Pesanan Otomatis
        $kodePesanan = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        // 4. Simpan Pesanan
        Pesanan::create([
            'kode_pesanan'   => $kodePesanan,
            'pelanggan_id'   => $pelanggan->id, // Langsung ambil dari data login
            'produk_id'      => $request->produk_id,
            'jumlah'         => $request->jumlah,
            'total_harga'    => $request->total_harga,
            'status_pesanan' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Booking berhasil! Tunjukkan Kode Pesanan ini ke kasir: <strong>' . $kodePesanan . '</strong>');
    }
}
