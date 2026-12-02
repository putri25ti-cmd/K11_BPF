<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['pelanggan.user', 'produk'])->latest()->get();
        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        // Perbaikan: gunakan ->get() setelah with('user')
        $pelanggan = Pelanggan::with('user')->get();
        $produk = Produk::all();
        return view('admin.pesanan.create', compact('pelanggan', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_pesanan' => 'required|unique:pesanan,kode_pesanan',
            'pelanggan_id' => 'required',
            'produk_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'total_harga' => 'required|numeric',
            'status_pesanan' => 'required'
        ]);

        Pesanan::create($request->all());

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        // Perbaikan: gunakan ->get() setelah with('user')
        $pelanggan = Pelanggan::with('user')->get();
        $produk = Produk::all();
        return view('admin.pesanan.edit', compact('pesanan', 'pelanggan', 'produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_pesanan'   => 'required|string',
            'pelanggan_id'   => 'required|exists:pelanggan,id',
            'produk_id'      => 'required|exists:produk,id',
            'jumlah'         => 'required|integer|min:1',
            'total_harga'    => 'required|numeric|min:0',
            'status_pesanan' => 'required|in:Pending,Diproses,Selesai,Dibatalkan',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        // Kembalikan stok otomatis jika status diubah menjadi Dibatalkan
        if ($pesanan->status_pesanan !== 'Dibatalkan' && $request->status_pesanan === 'Dibatalkan') {
            $pesanan->produk?->increment('stok', $pesanan->jumlah);
        }

        $pesanan->update([
            'kode_pesanan'   => $request->kode_pesanan,
            'pelanggan_id'   => $request->pelanggan_id,
            'produk_id'      => $request->produk_id,
            'jumlah'         => $request->jumlah,
            'total_harga'    => $request->total_harga,
            'status_pesanan' => $request->status_pesanan,
        ]);

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        // Kembalikan stok jika pesanan yang dihapus belum berstatus Selesai atau Dibatalkan
        if (in_array($pesanan->status_pesanan, ['Pending', 'Diproses'])) {
            $pesanan->produk?->increment('stok', $pesanan->jumlah);
        }

        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
