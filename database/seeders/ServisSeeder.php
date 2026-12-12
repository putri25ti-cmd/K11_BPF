<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ServisSeeder extends Seeder
{
    public function run(): void
    {
        $servisTable = $this->resolveServisTable();
        if (!$servisTable) {
            return;
        }

        $pelangganList = $this->resolvePelangganList();

        $items = [
            // Pengajuan Servis Masuk (Menunggu Konfirmasi)
            [
                'nomor_tiket'       => 'TIKET-20261212-2M1A',
                'nama_pelanggan'    => 'Budi Santoso',
                'no_hp'             => '081234567890',
                'keluhan'           => 'Layar LCD pecah dan garis hijau di pinggir',
                'status_servis'     => 'Menunggu Konfirmasi',
                'status_pembayaran' => 'Belum Lunas',
                'total_biaya'       => 250000,
            ],
            [
                'nomor_tiket'       => 'TIKET-20261211-6M2B',
                'nama_pelanggan'    => 'Rina Wijaya',
                'no_hp'             => '081365412233',
                'keluhan'           => 'Baterai drop cepat mati di bawah 25 persen',
                'status_servis'     => 'Menunggu Konfirmasi',
                'status_pembayaran' => 'Belum Lunas',
                'total_biaya'       => 160000,
            ],

            // Status Servis & Pembayaran (Siap Diambil)
            [
                'nomor_tiket'       => 'TIKET-20261209-4S1L',
                'nama_pelanggan'    => 'Dedi Pratama',
                'no_hp'             => '082170984411',
                'keluhan'           => 'Ganti konektor charger dan bersihkan port USB-C',
                'status_servis'     => 'Siap Diambil',
                'status_pembayaran' => 'Lunas',
                'total_biaya'       => 350000,
            ],
            [
                'nomor_tiket'       => 'TIKET-20261207-8S2B',
                'nama_pelanggan'    => 'Nadia Safitri',
                'no_hp'             => '085263119087',
                'keluhan'           => 'Speaker bawah pecah suara saat volume tinggi',
                'status_servis'     => 'Siap Diambil',
                'status_pembayaran' => 'Belum Lunas',
                'total_biaya'       => 185000,
            ],
            [
                'nomor_tiket'       => 'TIKET-20261206-1S3K',
                'nama_pelanggan'    => 'Andi Saputra',
                'no_hp'             => '081275438899',
                'keluhan'           => 'Kalibrasi sensor proximity dan ganti backdoor retak',
                'status_servis'     => 'Siap Diambil',
                'status_pembayaran' => 'Bayar Saat Pengambilan',
                'total_biaya'       => 125000,
            ],
        ];

        foreach ($items as $index => $item) {
            $pelanggan = $pelangganList->isNotEmpty()
                ? $pelangganList[$index % $pelangganList->count()]
                : null;

            $this->upsertServis($servisTable, $item, $pelanggan);
        }
    }

    private function upsertServis(string $servisTable, array $item, ?object $pelanggan): void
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
            return;
        }

        DB::table($servisTable)->insert($data);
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
