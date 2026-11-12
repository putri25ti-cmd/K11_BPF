<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class ServisController extends Controller
{
    // Menampilkan daftar servis di panel admin
    public function index()
    {
        $data_servis = Servis::with(['pelanggan.user', 'pelanggan'])->latest()->get();
        return view('admin.servis.index', compact('data_servis'));
    }

    // Menampilkan form tambah servis
    public function create()
    {
        $data_pelanggan = Pelanggan::with('user')->get();
        return view('admin.servis.create', compact('data_pelanggan'));
    }

    // Menyimpan data servis baru dan generate nomor tiket otomatis
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'keluhan_kerusakan' => 'required|string',
            'metode_pembayaran' => 'required|string|max:50',
        ]);

        // Generate nomor tiket otomatis (Contoh: TIKET-20261110-A1B2)
        $nomorTiket = 'TIKET-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        Servis::create([
            'pelanggan_id' => $request->pelanggan_id,
            'nomor_tiket' => $nomorTiket,
            'keluhan_kerusakan' => $request->keluhan_kerusakan,
            'status_servis' => 'Menunggu Konfirmasi',
            'total_biaya' => $request->total_biaya ?? 0,
            'status_pembayaran' => 'Belum Lunas',
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        return redirect()->route('servis.index')->with('success', 'Tiket servis berhasil dibuat dengan nomor: ' . $nomorTiket);
    }

    // Menampilkan form edit servis
    public function edit($id)
    {
        $servis = Servis::findOrFail($id);
        $data_pelanggan = Pelanggan::with('user')->get();
        return view('admin.servis.edit', compact('servis', 'data_pelanggan'));
    }

    // Memperbarui data servis dari form edit
    public function update(Request $request, $id)
    {
        $servis = Servis::findOrFail($id);

        $request->validate([
            'pelanggan_id' => 'required',
            'keluhan_kerusakan' => 'required|string',
            'status_servis' => 'required',
            'total_biaya' => 'required|numeric',
            'status_pembayaran' => 'required',
            'metode_pembayaran' => 'required|string|max:50',
        ]);

        $servis->update($request->all());

        return redirect()->route('servis.index')->with('success', 'Data servis berhasil diperbarui!');
    }

    // Fungsi untuk memperbarui status servis secara cepat (opsional)
    public function updateStatus(Request $request, $id)
    {
        $servis = Servis::findOrFail($id);

        if($request->filled('status_servis')) {
            $servis->status_servis = $request->status_servis;
        }

        if($request->filled('total_biaya')) {
            $servis->total_biaya = $request->total_biaya;
        }

        if($request->filled('status_pembayaran')) {
            $servis->status_pembayaran = $request->status_pembayaran;
        }

        $servis->save();

        return redirect()->back()->with('success', 'Status dan data servis berhasil diperbarui!');
    }

    // Menghapus data servis
    public function destroy($id)
    {
        $servis = Servis::findOrFail($id);
        $servis->delete();

        return redirect()->back()->with('success', 'Data servis berhasil dihapus!');
    }
}
