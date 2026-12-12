<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServisController extends Controller
{
    public function index()
    {
        $data_servis = Servis::with(['pelanggan.user', 'antreanPrioritas'])
            ->where(function ($query) {
                $query->where('status_servis', 'Siap Diambil')
                    ->orWhereDoesntHave('antreanPrioritas', function ($sub) {
                        $sub->whereIn('status_prioritas', ['Prioritas Tinggi', 'Prioritas Rendah']);
                    });
            })
            ->latest()
            ->get();

        return view('admin.servis.index', compact('data_servis'));
    }

    public function create()
    {
        $data_pelanggan = Pelanggan::with('user')->get();

        return view('admin.servis.create', compact('data_pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'keluhan_kerusakan' => 'required|string',
            'total_biaya' => 'nullable|numeric|min:0',
            'status_pembayaran' => 'nullable|in:Belum Lunas,Bayar Saat Pengambilan,Lunas',
            'metode_pembayaran' => 'nullable|string|max:50',
        ]);

        $nomorTiket = 'TIKET-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        $servis = Servis::create([
            'pelanggan_id' => $request->pelanggan_id,
            'nomor_tiket' => $nomorTiket,
            'keluhan_kerusakan' => $request->keluhan_kerusakan,
            'status_servis' => 'Menunggu Konfirmasi',
            'total_biaya' => $request->total_biaya ?? 0,
            'status_pembayaran' => $request->status_pembayaran ?? 'Belum Lunas',
            'metode_pembayaran' => $request->metode_pembayaran ?? '',
        ]);

        return redirect()->route('servis.index')
            ->with('success', 'Tiket servis berhasil dibuat dengan nomor: ' . $servis->nomor_tiket);
    }

    public function show($id)
    {
        $servis = Servis::with(['pelanggan.user', 'antreanPrioritas'])->findOrFail($id);

        return view('admin.servis.show', compact('servis'));
    }

    public function edit($id)
    {
        $servis = Servis::findOrFail($id);
        $pelanggan = Pelanggan::with('user')->get();

        return view('admin.servis.edit', compact('servis', 'pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'keluhan_kerusakan' => 'required|string',
            'status_servis' => 'required|string|max:50',
            'total_biaya' => 'nullable|numeric|min:0',
            'status_pembayaran' => 'nullable|in:Belum Lunas,Bayar Saat Pengambilan,Lunas',
            'metode_pembayaran' => 'nullable|string|max:50',
        ]);

        $servis = Servis::findOrFail($id);
        $servis->update([
            'pelanggan_id' => $request->pelanggan_id,
            'keluhan_kerusakan' => $request->keluhan_kerusakan,
            'status_servis' => $request->status_servis,
            'total_biaya' => $request->total_biaya ?? 0,
            'status_pembayaran' => $request->status_pembayaran ?? 'Belum Lunas',
            'metode_pembayaran' => $request->metode_pembayaran ?? '',
        ]);

        return redirect()->route('servis.index')
            ->with('success', 'Data servis berhasil diperbarui.');
    }

    public function updateStatusPembayaran(Request $request, $id)
    {
        $request->validate([
            'status_servis' => 'required|in:Menunggu Konfirmasi,Antre Prioritas,Sedang Dikerjakan,Siap Diambil,Selesai,Diambil,Ditolak',
            'total_biaya' => 'required|numeric|min:0',
            'status_pembayaran' => 'required|in:Belum Lunas,Bayar Saat Pengambilan,Lunas',
        ]);

        $servis = Servis::findOrFail($id);
        $servis->update([
            'status_servis' => $request->status_servis,
            'total_biaya' => $request->total_biaya,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        return redirect()->back()
            ->with('success', 'Status servis, total biaya, dan status pembayaran tiket ' . $servis->nomor_tiket . ' berhasil disimpan.');
    }

    public function destroy($id)
    {
        $servis = Servis::findOrFail($id);
        $servis->delete();

        return redirect()->route('servis.index')
            ->with('success', 'Data servis berhasil dihapus.');
    }

    public function tandaiSelesai($id)
    {
        $servis = Servis::findOrFail($id);
        $servis->update([
            'status_servis' => 'Selesai',
        ]);

        return redirect()->back()
            ->with('success', 'Tiket ' . $servis->nomor_tiket . ' ditandai Selesai.');
    }
}
