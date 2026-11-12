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
        $pesanan = Pesanan::findOrFail($id);

        if ($request->has('status_pesanan') && count($request->all()) == 2) {
            $pesanan->status_pesanan = $request->status_pesanan;
            $pesanan->save();
        } else {
            $pesanan->update($request->all());
        }

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil dihapus!');
    }
}
