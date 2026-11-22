<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use App\Models\AntreanPrioritas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntreanPrioritasController extends Controller
{
    public function index()
    {
        $antreanPrioritas = AntreanPrioritas::with('servis.pelanggan.user')
            ->whereIn('status_prioritas', ['Prioritas Tinggi', 'Prioritas Rendah'])
            ->orderBy('urutan_prioritas', 'asc')
            ->get();

        return view('admin.antreanprioritas.index', compact('antreanPrioritas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'servis_id' => 'required|exists:servis,id',
            'status_prioritas' => 'nullable|in:Prioritas Tinggi,Prioritas Rendah',
        ]);

        return $this->terima($request, $request->servis_id);
    }

    public function terima(Request $request, $servisId)
    {
        $request->validate([
            'status_prioritas' => 'nullable|in:Prioritas Tinggi,Prioritas Rendah',
        ]);

        $statusPrioritas = $request->input('status_prioritas', 'Prioritas Tinggi');

        DB::transaction(function () use ($servisId, $statusPrioritas) {
            $servis = Servis::findOrFail($servisId);

            $servis->update([
                'status_servis' => 'Antre Prioritas',
            ]);

            if ($statusPrioritas === 'Prioritas Tinggi') {
                AntreanPrioritas::whereIn('status_prioritas', ['Prioritas Tinggi', 'Prioritas Rendah'])
                    ->increment('urutan_prioritas');

                $urutanBaru = 1;
            } else {
                $maxUrutan = AntreanPrioritas::whereIn('status_prioritas', ['Prioritas Tinggi', 'Prioritas Rendah'])
                    ->max('urutan_prioritas') ?? 0;

                $urutanBaru = $maxUrutan + 1;
            }

            AntreanPrioritas::create([
                'servis_id' => $servis->id,
                'urutan_prioritas' => $urutanBaru,
                'disetujui_oleh' => null,
                'status_prioritas' => $statusPrioritas,
            ]);

            $this->rapikanUrutanAntrean();
        });

        return redirect()->route('antrean-prioritas.index')
            ->with('success', 'Tiket masuk ke Antrean Prioritas sebagai ' . $statusPrioritas . '.');
    }

    public function tolak(Request $request, $servisId)
    {
        $servis = Servis::findOrFail($servisId);

        DB::transaction(function () use ($servis) {
            AntreanPrioritas::where('servis_id', $servis->id)->delete();

            $servis->update([
                'status_servis' => 'Ditolak',
            ]);

            $this->rapikanUrutanAntrean();
        });

        return redirect()->back()
            ->with('info', 'Pengajuan servis ditolak. Status di sisi pelanggan otomatis berubah menjadi Ditolak.');
    }

    public function selesai(Request $request, $id)
{
    $request->validate([
        'status_servis' => 'required|in:Sedang Dikerjakan,Siap Diambil,Selesai',
        'total_biaya' => 'required|numeric|min:0',
        'status_pembayaran' => 'required|in:Belum Lunas,Bayar Saat Pengambilan,Lunas',
    ]);

    $prioritas = AntreanPrioritas::with('servis')->findOrFail($id);

    DB::transaction(function () use ($request, $prioritas) {
        if ($prioritas->servis) {
            $prioritas->servis->update([
                'status_servis' => $request->status_servis,
                'total_biaya' => $request->total_biaya,
                'status_pembayaran' => $request->status_pembayaran,
            ]);
        }

        if (in_array($request->status_servis, ['Siap Diambil', 'Selesai'])) {
            $prioritas->update([
                'status_prioritas' => 'Selesai',
            ]);
        }

        $this->rapikanUrutanAntrean();
    });

    return redirect()->back()
        ->with('success', 'Status servis (' . $request->status_servis . ') dan pembayaran (' . $request->status_pembayaran . ') berhasil disimpan.');
}

    public function destroy($id)
    {
        $prioritas = AntreanPrioritas::with('servis')->findOrFail($id);

        DB::transaction(function () use ($prioritas) {
            if ($prioritas->servis && in_array($prioritas->servis->status_servis, ['Antre Prioritas', 'Sedang Dikerjakan'])) {
                $prioritas->servis->update([
                    'status_servis' => 'Menunggu Konfirmasi',
                ]);
            }

            $prioritas->delete();

            $this->rapikanUrutanAntrean();
        });

        return redirect()->back()
            ->with('success', 'Tiket dikeluarkan dari antrean prioritas.');
    }

    private function rapikanUrutanAntrean(): void
    {
        $antreanAktif = AntreanPrioritas::whereIn('status_prioritas', ['Prioritas Tinggi', 'Prioritas Rendah'])
            ->orderBy('urutan_prioritas', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        foreach ($antreanAktif as $index => $item) {
            $urutanBenar = $index + 1;
            if ($item->urutan_prioritas !== $urutanBenar) {
                $item->update(['urutan_prioritas' => $urutanBenar]);
            }
        }
    }
}
