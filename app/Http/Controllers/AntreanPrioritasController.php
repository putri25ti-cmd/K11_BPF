<?php

namespace App\Http\Controllers;

use App\Models\AntreanPrioritas;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

            if (Schema::hasColumn('servis', 'status_servis')) {
                $servis->update([
                    'status_servis' => 'Sedang Dikerjakan',
                ]);
            }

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

    public function updateEstimasiBiaya(Request $request, $id)
    {
        $request->validate([
            'estimasi_biaya' => 'required|string|max:100',
            'total_biaya'    => 'nullable|string|max:50',
            'catatan_biaya'  => 'nullable|string|max:255',
        ]);

        $prioritas = AntreanPrioritas::with('servis')->findOrFail($id);
        $servis = $prioritas->servis;

        if (!$servis) {
            return redirect()->back()->withErrors(['error' => 'Data servis tidak ditemukan.']);
        }

        $estimasiTeks = trim((string) $request->input('estimasi_biaya', '0'));
        if ($estimasiTeks === '') {
            $estimasiTeks = '0';
        }

        $catatanTambahan = trim((string) $request->input('catatan_biaya', ''));
        $totalBiayaBersih = preg_replace('/\D+/', '', (string) $request->input('total_biaya', ''));

        preg_match_all('/\d+/', str_replace('.', '', $estimasiTeks), $matches);
        $angkaEstimasiList = collect($matches[0] ?? [])
            ->map(fn($n) => (float) $n)
            ->filter(fn($n) => $n >= 0);
        $estimasiAngkaTertinggi = $angkaEstimasiList->isNotEmpty()
            ? min((float) $angkaEstimasiList->max(), 9999999999999.99)
            : 0;

        if ($totalBiayaBersih !== '') {
            $totalBiayaAngka = min((float) $totalBiayaBersih, 9999999999999.99);
        } else {
            $totalBiayaAngka = $estimasiAngkaTertinggi;
        }

        $catatanGabungan = '';
        if ($catatanTambahan !== '' && $estimasiTeks !== '') {
            $catatanGabungan = $catatanTambahan . '||' . $estimasiTeks;
        } elseif ($catatanTambahan !== '') {
            $catatanGabungan = $catatanTambahan;
        } elseif ($estimasiTeks !== '') {
            $catatanGabungan = $estimasiTeks;
        }

        $updateData = [
            'total_biaya' => $totalBiayaAngka,
        ];

        // Jika estimasi 0, tidak perlu menunggu konfirmasi pelanggan (langsung Disetujui)
        $statusKonfBaru = $estimasiAngkaTertinggi > 0 ? 'Menunggu Konfirmasi' : 'Disetujui';

        if (Schema::hasColumn('servis', 'status_konfirmasi_biaya')) {
            $updateData['status_konfirmasi_biaya'] = $statusKonfBaru;
        }
        if (Schema::hasColumn('servis', 'catatan_biaya')) {
            $updateData['catatan_biaya'] = $catatanGabungan !== ''
                ? mb_substr($catatanGabungan, 0, 255)
                : null;
        }

        $servis->update($updateData);

        $pesanSukses = $statusKonfBaru === 'Disetujui'
            ? 'Estimasi biaya 0 disimpan (langsung Disetujui) untuk tiket ' . ($servis->nomor_tiket ?? ('SRV-' . $servis->id)) . '.'
            : 'Estimasi & total biaya tiket ' . ($servis->nomor_tiket ?? ('SRV-' . $servis->id)) . ' berhasil disimpan.';

        return redirect()->back()->with('success', $pesanSukses);
    }

    public function tolak(Request $request, $servisId)
    {
        $servis = Servis::findOrFail($servisId);

        DB::transaction(function () use ($servis) {
            AntreanPrioritas::where('servis_id', $servis->id)->delete();

            if (Schema::hasColumn('servis', 'status_servis')) {
                $servis->update([
                    'status_servis' => 'Ditolak',
                ]);
            }

            $this->rapikanUrutanAntrean();
        });

        return redirect()->back()
            ->with('info', 'Pengajuan servis ditolak. Status di sisi pelanggan otomatis berubah menjadi Ditolak.');
    }

    public function selesai(Request $request, $id)
    {
        $request->validate([
            'status_servis'     => 'required|in:Sedang Dikerjakan,Siap Diambil',
            'total_biaya'       => 'required|string|max:50',
            'status_pembayaran' => 'required|in:Belum Lunas,Bayar Saat Pengambilan,Lunas',
        ]);

        $prioritas = AntreanPrioritas::with('servis')->findOrFail($id);

        if (
            $prioritas->servis &&
            Schema::hasColumn('servis', 'status_konfirmasi_biaya') &&
            $prioritas->servis->status_konfirmasi_biaya === 'Menunggu Konfirmasi'
        ) {
            return redirect()->back()
                ->withErrors(['error' => 'Estimasi biaya masih menunggu persetujuan pelanggan sebelum tiket diselesaikan.']);
        }

        $totalBiayaBersih = preg_replace('/\D+/', '', (string) $request->input('total_biaya', '0'));
        $totalBiayaAngka = $totalBiayaBersih !== ''
            ? min((float) $totalBiayaBersih, 9999999999999.99)
            : 0;

        DB::transaction(function () use ($request, $prioritas, $totalBiayaAngka) {
            if ($prioritas->servis) {
                $servisUpdate = [
                    'status_servis'     => $request->status_servis,
                    'total_biaya'       => $totalBiayaAngka,
                    'status_pembayaran' => $request->status_pembayaran,
                ];

                if (Schema::hasColumn('servis', 'status_konfirmasi_biaya')) {
                    $servisUpdate['status_konfirmasi_biaya'] = 'Disetujui';
                }

                $prioritas->servis->update($servisUpdate);
            }

            if (in_array($request->status_servis, ['Siap Diambil', 'Sedang Dikerjakan'])) {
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
            if ($prioritas->servis && Schema::hasColumn('servis', 'status_servis')) {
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
