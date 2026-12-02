<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Produk;
use App\Models\Pesanan;

class BookingController extends Controller
{
    public function create()
    {
        $produks = Produk::where('stok', '>', 0)->get();
        return view('frontend.booking', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah'    => 'required|integer|min:1',
        ]);

        $pelanggan = Auth::user()->pelanggan;
        if (!$pelanggan) {
            return back()->withErrors([
                'msg' => 'Akun Anda belum terdaftar di data pelanggan. Silakan daftar menggunakan akun pelanggan terlebih dahulu.'
            ]);
        }

        $produk = Produk::findOrFail($request->produk_id);
        if ($request->jumlah > $produk->stok) {
            return back()->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia (' . $produk->stok . ').']);
        }

        $kodePesanan = 'BKG-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        $totalHarga  = $produk->harga * $request->jumlah;

        Pesanan::create([
            'kode_pesanan'   => $kodePesanan,
            'pelanggan_id'   => $pelanggan->id,
            'produk_id'      => $produk->id,
            'jumlah'         => $request->jumlah,
            'total_harga'    => $totalHarga,
            'status_pesanan' => 'Pending',
        ]);

        // Kurangi stok produk saat dibooking
        $produk->decrement('stok', $request->jumlah);

        return redirect()->route('pesanan.saya')->with(
            'success',
            "Booking berhasil! Nomor Pesanan Anda: <b>{$kodePesanan}</b>. Tunjukkan kode ini di kasir maksimal dalam 1x24 jam."
        );
    }

    public function riwayat()
    {
        $pelanggan = Auth::user()->pelanggan;

        $pesanans = $pelanggan
            ? Pesanan::with('produk')->where('pelanggan_id', $pelanggan->id)->latest()->get()
            : collect();

        return view('frontend.pesanan-saya', compact('pesanans'));
    }
}
