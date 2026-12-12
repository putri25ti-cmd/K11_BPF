<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        $table = Schema::hasTable('pesanan') // Mengecek apakah di database ada tabel bernama pesanan
            ? 'pesanan'
            : (Schema::hasTable('pesanans') ? 'pesanans' : null);

        if (!$table) {
            return;
        }

        // Mengambil daftar pelanggan dan produk yang sudah ada di database, lalu menyiapkan 7 daftar pesanan contoh lengkap dengan kode transaksi TRX, jumlah beli, dan statusnya
        $pelangganList = $this->resolvePelangganList();
        $produkList = $this->resolveProdukList();

        $items = [
            [
                'kode'   => 'TRX-20261212-001',
                'jumlah' => 1,
                'status' => 'Selesai',
            ],
            [
                'kode'   => 'TRX-20261212-002',
                'jumlah' => 2,
                'status' => 'Diproses',
            ],
            [
                'kode'   => 'TRX-20261212-003',
                'jumlah' => 1,
                'status' => 'Menunggu Konfirmasi',
            ],
            [
                'kode'   => 'TRX-20261212-004',
                'jumlah' => 3,
                'status' => 'Diproses',
            ],
            [
                'kode'   => 'TRX-20261212-005',
                'jumlah' => 1,
                'status' => 'Selesai',
            ],
            [
                'kode'   => 'TRX-20261212-006',
                'jumlah' => 2,
                'status' => 'Menunggu Konfirmasi',
            ],
            [
                'kode'   => 'TRX-20261212-007',
                'jumlah' => 1,
                'status' => 'Selesai',
            ],
        ];

        // Memproses ke-7 pesanan satu per satu. Kode ini memasangkan pesanan dengan pelanggan dan produk secara bergiliran, lalu mengalikan harga produk × jumlah untuk mendapatkan totalHarga
        foreach ($items as $index => $item) {
            $pelanggan = $pelangganList->isNotEmpty()
                ? $pelangganList[$index % $pelangganList->count()]
                : null;

            $produk = $produkList->isNotEmpty()
                ? $produkList[$index % $produkList->count()]
                : null;

            $hargaSatuan = (int) ($produk->harga ?? 75000);
            $jumlah = (int) $item['jumlah'];
            $totalHarga = $hargaSatuan * $jumlah;

            // Menyusun data ke dalam array $row secara hati-hati
            $row = [];

            if (Schema::hasColumn($table, 'kode_pesanan')) {
                $row['kode_pesanan'] = $item['kode'];
            } elseif (Schema::hasColumn($table, 'kode')) {
                $row['kode'] = $item['kode'];
            }

            if ($pelanggan && Schema::hasColumn($table, 'pelanggan_id') && isset($pelanggan->id)) {
                $row['pelanggan_id'] = (int) $pelanggan->id;
            }

            if ($produk) {
                if (Schema::hasColumn($table, 'produk_id') && isset($produk->id)) {
                    $row['produk_id'] = (int) $produk->id;
                }
                if (Schema::hasColumn($table, 'nama_produk') && isset($produk->nama_produk)) {
                    $row['nama_produk'] = $produk->nama_produk;
                }
            }

            if (Schema::hasColumn($table, 'jumlah')) {
                $row['jumlah'] = $jumlah;
            } elseif (Schema::hasColumn($table, 'qty')) {
                $row['qty'] = $jumlah;
            }

            if (Schema::hasColumn($table, 'total_harga')) {
                $row['total_harga'] = $totalHarga;
            } elseif (Schema::hasColumn($table, 'total')) {
                $row['total'] = $totalHarga;
            }

            if (Schema::hasColumn($table, 'status')) {
                $row['status'] = $item['status'];
            }

            if (Schema::hasColumn($table, 'created_at')) {
                $row['created_at'] = now();
            }
            if (Schema::hasColumn($table, 'updated_at')) {
                $row['updated_at'] = now();
            }

            // Simpan ke Database Tanpa Duplikat
            $uniqueCol = Schema::hasColumn($table, 'kode_pesanan')
                ? 'kode_pesanan'
                : (Schema::hasColumn($table, 'kode') ? 'kode' : null);

            if ($uniqueCol) {
                DB::table($table)->updateOrInsert([$uniqueCol => $item['kode']], $row);
            } else {
                DB::table($table)->insert($row);
            }
        }
    }

    private function resolvePelangganList() // Mengecek tabel pelanggan/pelanggans. Jika kosong, otomatis isi 1 data "Pelanggan Contoh"
    {
        $pelangganTable = Schema::hasTable('pelanggan')
            ? 'pelanggan'
            : (Schema::hasTable('pelanggans') ? 'pelanggans' : null);

        if ($pelangganTable) {
            $rows = DB::table($pelangganTable)->orderBy('id')->get();
            if ($rows->isNotEmpty()) {
                return $rows;
            }

            $dummy = [];
            if (Schema::hasColumn($pelangganTable, 'nama')) {
                $dummy['nama'] = 'Pelanggan Contoh';
            } elseif (Schema::hasColumn($pelangganTable, 'nama_pelanggan')) {
                $dummy['nama_pelanggan'] = 'Pelanggan Contoh';
            }

            if (Schema::hasColumn($pelangganTable, 'no_hp')) {
                $dummy['no_hp'] = '081234567890';
            } elseif (Schema::hasColumn($pelangganTable, 'nomor_hp')) {
                $dummy['nomor_hp'] = '081234567890';
            }

            if (Schema::hasColumn($pelangganTable, 'alamat')) {
                $dummy['alamat'] = 'Pekanbaru';
            }

            if (Schema::hasColumn($pelangganTable, 'created_at')) {
                $dummy['created_at'] = now();
            }
            if (Schema::hasColumn($pelangganTable, 'updated_at')) {
                $dummy['updated_at'] = now();
            }

            if (!empty($dummy)) {
                DB::table($pelangganTable)->insert($dummy);
                return DB::table($pelangganTable)->orderBy('id')->get();
            }
        }

        if (Schema::hasTable('users')) {
            return DB::table('users')->orderBy('id')->get();
        }

        return collect();
    }

    private function resolveProdukList() // Mengambil semua data dari tabel produk/produks
    {
        $produkTable = Schema::hasTable('produk')
            ? 'produk'
            : (Schema::hasTable('produks') ? 'produks' : null);

        if (!$produkTable) {
            return collect();
        }

        return DB::table($produkTable)->orderBy('id')->get();
    }
}
