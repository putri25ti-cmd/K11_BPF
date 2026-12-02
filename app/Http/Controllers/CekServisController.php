<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Servis;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CekServisController extends Controller
{
    public function index(Request $request)
    {
        $perangkatMap = session('perangkat_tiket', []);
        $notaTamu = session('riwayat_nota_tamu', []);
        $cariNota = trim((string) $request->query('nota', $request->query('search', '')));

        $prioritasMap = [];
        foreach (['antrean_prioritas', 'antrian_prioritas', 'prioritas_servis'] as $tabel) {
            if (Schema::hasTable($tabel) && Schema::hasColumn($tabel, 'servis_id') && Schema::hasColumn($tabel, 'status_prioritas')) {
                $prioritasMap = DB::table($tabel)
                    ->whereIn('status_prioritas', ['Prioritas Tinggi', 'Prioritas Rendah'])
                    ->pluck('status_prioritas', 'servis_id')
                    ->toArray();
                break;
            }
        }

        $query = Servis::latest();

        if (Auth::check()) {
            $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
            $extraIds = session('servis_tambahan_ids', []);

            if ($pelanggan || !empty($extraIds)) {
                $query->where(function ($q) use ($pelanggan, $extraIds) {
                    if ($pelanggan) {
                        $q->where('pelanggan_id', $pelanggan->id);
                    }
                    if (!empty($extraIds)) {
                        if ($pelanggan) {
                            $q->orWhereIn('id', $extraIds);
                        } else {
                            $q->whereIn('id', $extraIds);
                        }
                    }
                });

                if ($cariNota !== '') {
                    $query->where('nomor_tiket', 'like', '%' . $cariNota . '%');
                }

                $servisList = $query->get();
            } else {
                $servisList = collect();
            }
        } elseif ($cariNota !== '') {
            $servisList = $query->where('nomor_tiket', 'like', '%' . $cariNota . '%')->get();
        } elseif (!empty($notaTamu)) {
            $servisList = $query->whereIn('nomor_tiket', $notaTamu)->get();
        } else {
            $servisList = collect();
        }

        $riwayatServis = $servisList->map(function ($item) use ($perangkatMap, $prioritasMap) {
            $biayaAngka = (float) ($item->total_biaya ?? 0);
            $statusKonfirmasi = $item->status_konfirmasi_biaya ?? null;
            $catatanBiaya = $item->catatan_biaya ?? null;

            if ($statusKonfirmasi === 'Menunggu Konfirmasi' && !empty($catatanBiaya)) {
                $biayaFormat = $catatanBiaya;
            } elseif ($biayaAngka > 0) {
                $biayaFormat = 'Rp ' . number_format($biayaAngka, 0, ',', '.');
            } else {
                $biayaFormat = 'Menunggu Diagnosa';
            }

            $statusAsli = $item->status_servis ?? 'Menunggu Konfirmasi';
            $status = match ($statusAsli) {
                'Antre Prioritas', 'Sedang Dikerjakan' => 'Sedang Dikerjakan',
                'Siap Diambil'                         => 'Siap Diambil',
                'Selesai', 'Selesai & Diambil'       => 'Selesai',
                'Ditolak'                              => 'Ditolak',
                default                                => 'Menunggu Konfirmasi',
            };

            $teksMentah = $item->keluhan_kerusakan ?? $item->keluhan ?? '-';
            if (str_contains($teksMentah, ' || ')) {
                [$perangkatDariDb, $keluhanBersih] = explode(' || ', $teksMentah, 2);
                $perangkat = trim($perangkatDariDb) ?: 'Unit Servis';
                $keluhan = trim($keluhanBersih) ?: '-';
            } else {
                $notaKode = $item->nomor_tiket ?? ('SRV-' . $item->id);
                $perangkat = $perangkatMap[$notaKode] ?? 'Unit Servis';
                $keluhan = $teksMentah;
            }

            $style = match ($status) {
                'Sedang Dikerjakan' => [
                    'badge'      => 'bg-amber-100 text-amber-800 border border-amber-200',
                    'dot'        => 'bg-amber-500',
                    'keterangan' => 'Teknisi sedang mengerjakan perangkat.',
                ],
                'Siap Diambil' => [
                    'badge'      => 'bg-sky-100 text-sky-800 border border-sky-200',
                    'dot'        => 'bg-sky-500',
                    'keterangan' => 'Perangkat sudah siap diambil di toko.',
                ],
                'Selesai' => [
                    'badge'      => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                    'dot'        => 'bg-emerald-500',
                    'keterangan' => 'Perangkat telah selesai diproses.',
                ],
                'Ditolak' => [
                    'badge'      => 'bg-red-100 text-red-700 border border-red-200',
                    'dot'        => 'bg-red-500',
                    'keterangan' => 'Pengajuan servis belum dapat diproses.',
                ],
                default => [
                    'badge'      => 'bg-teal-100 text-teal-800 border border-teal-200',
                    'dot'        => 'bg-teal-500',
                    'keterangan' => 'Pengajuan servis telah diterima dan menunggu konfirmasi.',
                ],
            };

            return [
                'id'                      => $item->id,
                'nota'                    => $item->nomor_tiket ?? ('SRV-' . $item->id),
                'perangkat'               => $perangkat,
                'keluhan'                 => $keluhan,
                'tanggal'                 => optional($item->created_at)->format('d M Y') ?? '-',
                'status'                  => $status,
                'status_prioritas'        => $prioritasMap[$item->id] ?? null,
                'biaya'                   => $biayaFormat,
                'total_biaya'             => $biayaAngka > 0 ? $biayaAngka : null,
                'status_konfirmasi_biaya' => $statusKonfirmasi,
                'catatan_biaya'           => $catatanBiaya,
                'keterangan'              => $style['keterangan'],
                'badgeClass'              => $style['badge'],
                'dotClass'                => $style['dot'],
            ];
        })->values();

        return view('frontend.cek-servis', compact('riwayatServis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'nullable|string|max:120',
            'no_wa'          => 'nullable|string|max:30',
            'perangkat'      => 'required|string|max:120',
            'kategori'       => 'required|string|max:100',
            'keluhan'        => 'required|string',
        ]);

        if (Auth::check()) {
            $authUser = Auth::user();
            $pelanggan = Pelanggan::where('user_id', $authUser->id)->first();

            $namaInput = trim((string) ($authUser->name ?? $authUser->nama ?? $validated['nama_pelanggan'] ?? 'Pelanggan'));
            $noWaInput = trim((string) ($pelanggan->nomor_hp ?? $authUser->nomor_hp ?? $authUser->no_wa ?? $validated['no_wa'] ?? '-'));

            if (!$pelanggan) {
                $pelangganColumns = Schema::getColumnListing('pelanggan');
                $pelangganData = [
                    'user_id'  => $authUser->id,
                    'nomor_hp' => $noWaInput !== '' ? $noWaInput : '-',
                ];
                if (in_array('status', $pelangganColumns, true)) {
                    $pelangganData['status'] = 'Aktif';
                }
                $pelanggan = Pelanggan::create($pelangganData);
            }

            $pelangganId = $pelanggan->id;
            $dipakaiAkunLogin = true;
        } else {
            $namaInput = trim((string) ($validated['nama_pelanggan'] ?? ''));
            $noWaInput = trim((string) ($validated['no_wa'] ?? ''));
            [$pelangganId, $dipakaiAkunLogin] = $this->resolvePelangganId($namaInput, $noWaInput);
        }

        do {
            $nomorTiket = 'TIKET-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Servis::where('nomor_tiket', $nomorTiket)->exists());

        $keluhanMurni = trim($validated['kategori']) . ' - ' . trim($validated['keluhan']);

        $kandidatServis = [
            'pelanggan_id'      => $pelangganId,
            'nama_pelanggan'    => $namaInput,
            'no_wa'             => $noWaInput,
            'nomor_tiket'       => $nomorTiket,
            'keluhan_kerusakan' => $keluhanMurni,
            'status_servis'     => 'Menunggu Konfirmasi',
            'total_biaya'       => 0,
            'status_pembayaran' => 'Belum Lunas',
            'metode_pembayaran' => 'Bayar di Tempat',
        ];

        $servisColumns = Schema::getColumnListing('servis');
        $servisFillable = (new Servis())->getFillable();
        $allowedServisKeys = !empty($servisFillable)
            ? array_intersect($servisColumns, $servisFillable)
            : $servisColumns;

        $dataServis = [];
        foreach ($kandidatServis as $kolom => $nilai) {
            if (in_array($kolom, $allowedServisKeys, true) && !is_null($nilai)) {
                $dataServis[$kolom] = $nilai;
            }
        }

        $servisBaru = Servis::create($dataServis);

        if (!$dipakaiAkunLogin && isset($servisBaru->id)) {
            $extraIds = session('servis_tambahan_ids', []);
            $extraIds[] = $servisBaru->id;
            session(['servis_tambahan_ids' => array_values(array_unique($extraIds))]);
        }

        $perangkatMap = session('perangkat_tiket', []);
        $perangkatMap[$nomorTiket] = trim($validated['perangkat']);
        session(['perangkat_tiket' => $perangkatMap]);

        $notaTamu = session('riwayat_nota_tamu', []);
        $notaTamu[] = $nomorTiket;
        session(['riwayat_nota_tamu' => array_unique($notaTamu)]);

        return redirect()
            ->route('cek-servis')
            ->with('success_nota', $nomorTiket);
    }

    public function setujuBiaya($id)
    {
        $servis = Servis::findOrFail($id);

        if (Schema::hasColumn('servis', 'status_konfirmasi_biaya')) {
            $servis->update(['status_konfirmasi_biaya' => 'Disetujui']);
        }

        return redirect()->route('cek-servis')
            ->with('success', 'Estimasi biaya untuk tiket ' . ($servis->nomor_tiket ?? ('SRV-' . $servis->id)) . ' telah disetujui.');
    }

    public function tolakBiaya($id)
    {
        $servis = Servis::findOrFail($id);

        $updateData = [];
        if (Schema::hasColumn('servis', 'status_konfirmasi_biaya')) {
            $updateData['status_konfirmasi_biaya'] = 'Ditolak';
        }
        if (Schema::hasColumn('servis', 'status_servis')) {
            $updateData['status_servis'] = 'Ditolak';
        }

        if (!empty($updateData)) {
            $servis->update($updateData);
        }

        return redirect()->route('cek-servis')
            ->with('info', 'Estimasi biaya ditolak dan pengajuan servis ' . ($servis->nomor_tiket ?? ('SRV-' . $servis->id)) . ' ditandai Ditolak.');
    }

    private function resolvePelangganId(string $nama, string $noWa): array
    {
        $pelangganColumns = Schema::getColumnListing('pelanggan');
        $hasStatusCol = in_array('status', $pelangganColumns, true);
        $userColumns = Schema::getColumnListing('users');
        $namaCol = collect(['name', 'nama', 'nama_lengkap', 'username'])
            ->first(fn ($c) => in_array($c, $userColumns, true));

        if (Auth::check()) {
            $authUser = Auth::user();
            $namaAkun = $namaCol ? trim((string) ($authUser->{$namaCol} ?? '')) : '';

            if ($namaAkun !== '' && strcasecmp($namaAkun, $nama) === 0) {
                $loggedPelanggan = Pelanggan::where('user_id', $authUser->id)->first();
                if ($loggedPelanggan) {
                    return [$loggedPelanggan->id, true];
                }

                $pelangganData = [
                    'user_id'  => $authUser->id,
                    'nomor_hp' => $noWa,
                ];
                if ($hasStatusCol) {
                    $pelangganData['status'] = 'Aktif';
                }

                return [Pelanggan::create($pelangganData)->id, true];
            }
        }

        $userData = [];
        if ($namaCol) {
            $userData[$namaCol] = $nama;
        }
        if (in_array('email', $userColumns, true)) {
            $slug = Str::slug($nama) ?: 'pelanggan';
            $userData['email'] = $slug . '+' . Str::lower(Str::random(5)) . '@servis.local';
        }
        if (in_array('password', $userColumns, true)) {
            $userData['password'] = Hash::make(Str::random(12));
        }
        if (in_array('role', $userColumns, true)) {
            $userData['role'] = 'pelanggan';
        }

        $user = User::create($userData);

        $pelangganData = [
            'user_id'  => $user->id,
            'nomor_hp' => $noWa,
        ];
        if ($hasStatusCol) {
            $pelangganData['status'] = 'Aktif';
        }

        return [Pelanggan::create($pelangganData)->id, false];
    }
}
