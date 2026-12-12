<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AntreanPrioritasSeeder extends Seeder
{
    public function run(): void
    {
        $antreanTable = $this->resolveAntreanTable();
        $servisTable = $this->resolveServisTable();

        if (!$antreanTable || !$servisTable) {
            return;
        }

        DB::table($antreanTable)->delete();

        $pelangganList = $this->resolvePelangganList();

        $antreanItems = [
            [
                'nomor_tiket'       => 'TIKET-20261212-7P1A',
                'nama_pelanggan'    => 'Budi Santoso',
                'no_hp'             => '081234567890',
                'keluhan'           => 'Layar berkedip putih & touch tidak merespons saat ditekan',
                'urutan_prioritas'  => 1,
                'status_prioritas'  => 'Prioritas Tinggi',
                'status_servis'     => 'Sedang Dikerjakan',
                'status_pembayaran' => 'Belum Lunas',
                'total_biaya'       => 300000,
                'disetujui_oleh'    => null,
            ],
            [
                'nomor_tiket'       => 'TIKET-20261210-9P2B',
                'nama_pelanggan'    => 'Rina Wijaya',
                'no_hp'             => '081365412233',
                'keluhan'           => 'Kamera depan buram & aplikasi kamera force close',
                'urutan_prioritas'  => 2,
                'status_prioritas'  => 'Prioritas Tinggi',
                'status_servis'     => 'Sedang Dikerjakan',
                'status_pembayaran' => 'Belum Lunas',
                'total_biaya'       => 145000,
                'disetujui_oleh'    => null,
            ],
            [
                'nomor_tiket'       => 'TIKET-20261208-3P3C',
                'nama_pelanggan'    => 'Dedi Pratama',
                'no_hp'             => '082170984411',
                'keluhan'           => 'Tombol power & volume macet serta casing sudut penyok',
                'urutan_prioritas'  => 3,
                'status_prioritas'  => 'Prioritas Rendah',
                'status_servis'     => 'Sedang Dikerjakan',
                'status_pembayaran' => 'Belum Lunas',
                'total_biaya'       => 420000,
                'disetujui_oleh'    => null,
            ],
            [
                'nomor_tiket'       => 'TIKET-20261205-5P4D',
                'nama_pelanggan'    => 'Nadia Safitri',
                'no_hp'             => '085263119087',
                'keluhan'           => 'Sinyal sering hilang timbul & Wi-Fi lemah di jarak dekat',
                'urutan_prioritas'  => 4,
                'status_prioritas'  => 'Prioritas Rendah',
                'status_servis'     => 'Sedang Dikerjakan',
                'status_pembayaran' => 'Belum Lunas',
                'total_biaya'       => 190000,
                'disetujui_oleh'    => null,
            ],
        ];

        foreach ($antreanItems as $index => $item) {
            $pelanggan = $pelangganList->isNotEmpty()
                ? $pelangganList[$index % $pelangganList->count()]
                : null;

            $servisId = $this->upsertServisPrioritas($servisTable, $item, $pelanggan);
            if (!$servisId) {
                continue;
            }

            $row = [];

            if (Schema::hasColumn($antreanTable, 'servis_id')) {
                $row['servis_id'] = $servisId;
            } elseif (Schema::hasColumn($antreanTable, 'servis_hp_id')) {
                $row['servis_hp_id'] = $servisId;
            }

            if (Schema::hasColumn($antreanTable, 'urutan_prioritas')) {
                $row['urutan_prioritas'] = $item['urutan_prioritas'];
            } elseif (Schema::hasColumn($antreanTable, 'urutan')) {
                $row['urutan'] = $item['urutan_prioritas'];
            }

            if (Schema::hasColumn($antreanTable, 'status_prioritas')) {
                $row['status_prioritas'] = $item['status_prioritas'];
            }

            if (Schema::hasColumn($antreanTable, 'disetujui_oleh')) {
                $row['disetujui_oleh'] = $item['disetujui_oleh'];
            }

            if (Schema::hasColumn($antreanTable, 'created_at')) {
                $row['created_at'] = now();
            }
            if (Schema::hasColumn($antreanTable, 'updated_at')) {
                $row['updated_at'] = now();
            }

            DB::table($antreanTable)->insert($row);
        }
    }

    private function upsertServisPrioritas(string $servisTable, array $item, ?object $pelanggan): ?int
    {
        $data = [];

        if (Schema::hasColumn($servisTable, 'nomor_tiket')) {
            $data['nomor_tiket'] = $item['nomor_tiket'];
        } elseif (Schema::hasColumn($servisTable, 'kode_tiket')) {
            $data['kode_tiket'] = $item['nomor_tiket'];
        }

        if ($pelanggan && Schema::hasColumn($servisTable, 'pelanggan_id') && isset($pelanggan->id)) {
            $data['pelanggan_id'] = (int) $pelanggan->id;
        }

        if (Schema::hasColumn($servisTable, 'nama_pelanggan')) {
            $data['nama_pelanggan'] = $item['nama_pelanggan'];
        } elseif (Schema::hasColumn($servisTable, 'nama')) {
            $data['nama'] = $item['nama_pelanggan'];
        }

        if (Schema::hasColumn($servisTable, 'no_hp')) {
            $data['no_hp'] = $item['no_hp'];
        } elseif (Schema::hasColumn($servisTable, 'nomor_hp')) {
            $data['nomor_hp'] = $item['no_hp'];
        }

        if (Schema::hasColumn($servisTable, 'keluhan_kerusakan')) {
            $data['keluhan_kerusakan'] = $item['keluhan'];
        } elseif (Schema::hasColumn($servisTable, 'keluhan')) {
            $data['keluhan'] = $item['keluhan'];
        }

        if (Schema::hasColumn($servisTable, 'status_servis')) {
            $data['status_servis'] = $item['status_servis'];
        } elseif (Schema::hasColumn($servisTable, 'status')) {
            $data['status'] = $item['status_servis'];
        }

        if (Schema::hasColumn($servisTable, 'status_pembayaran')) {
            $data['status_pembayaran'] = $item['status_pembayaran'];
        }

        if (Schema::hasColumn($servisTable, 'total_biaya')) {
            $data['total_biaya'] = $item['total_biaya'];
        } elseif (Schema::hasColumn($servisTable, 'estimasi_biaya')) {
            $data['estimasi_biaya'] = $item['total_biaya'];
        }

        if (Schema::hasColumn($servisTable, 'created_at')) {
            $data['created_at'] = now();
        }
        if (Schema::hasColumn($servisTable, 'updated_at')) {
            $data['updated_at'] = now();
        }

        $tiketCol = Schema::hasColumn($servisTable, 'nomor_tiket')
            ? 'nomor_tiket'
            : (Schema::hasColumn($servisTable, 'kode_tiket') ? 'kode_tiket' : null);

        if ($tiketCol) {
            DB::table($servisTable)->updateOrInsert([$tiketCol => $item['nomor_tiket']], $data);
            $record = DB::table($servisTable)->where($tiketCol, $item['nomor_tiket'])->first();
            return $record ? (int) $record->id : null;
        }

        return (int) DB::table($servisTable)->insertGetId($data);
    }

    private function resolveAntreanTable(): ?string
    {
        foreach (['antrean_prioritas', 'antrean_prioritas_servis', 'antreans'] as $candidate) {
            if (Schema::hasTable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function resolveServisTable(): ?string
    {
        foreach (['servis', 'servis_hp', 'servis_hps', 'pengajuan_servis'] as $candidate) {
            if (Schema::hasTable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function resolvePelangganList()
    {
        foreach (['pelanggan', 'pelanggans', 'users'] as $candidate) {
            if (Schema::hasTable($candidate)) {
                return DB::table($candidate)->orderBy('id')->get();
            }
        }

        return collect();
    }
}
