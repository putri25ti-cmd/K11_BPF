<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            [
                'nama_produk' => 'Casing iPhone 13 Pro Clear',
                'foto'        => 'assets-admin/img/Produk/CasingIphone13.jpg',
                'kategori'    => 'Casing & Pelindung',
                'harga'       => 45000,
                'stok'        => 12,
                'deskripsi'   => 'Casing bening lentur untuk iPhone 13 Pro dengan perlindungan sudut anti-bentur.',
            ],
            [
                'nama_produk' => 'Adaptor Charger 20W Type-C',
                'foto'        => 'assets-admin/img/Produk/AdaptorCharger20W.jpg',
                'kategori'    => 'Charger & Kabel',
                'harga'       => 120000,
                'stok'        => 2,
                'deskripsi'   => 'Adaptor charger 20W Type-C untuk pengisian harian yang stabil dan praktis.',
            ],
            [
                'nama_produk' => 'Tempered Glass Samsung S23',
                'foto'        => 'assets-admin/img/Produk/TemperedGlassSamsung.jpg',
                'kategori'    => 'Casing & Pelindung',
                'harga'       => 35000,
                'stok'        => 8,
                'deskripsi'   => 'Kaca pelindung layar presisi untuk Samsung S23 dengan lapisan anti-minyak.',
            ],
            [
                'nama_produk' => 'Kabel Data Type-C Fast Charging',
                'foto'        => 'assets-admin/img/Produk/kabel1.jpg',
                'kategori'    => 'Charger & Kabel',
                'harga'       => 25000,
                'stok'        => 24,
                'deskripsi'   => 'Kabel data USB Type-C fast charging untuk pengisian daya dan transfer file harian.',
            ],
            [
                'nama_produk' => 'Softcase Silicone iPhone 14',
                'foto'        => 'assets-admin/img/Produk/SoftSilicon.jpg',
                'kategori'    => 'Casing & Pelindung',
                'harga'       => 50000,
                'stok'        => 15,
                'deskripsi'   => 'Softcase silikon halus untuk iPhone 14 yang nyaman digenggam dan anti-slip.',
            ],
            [
                'nama_produk' => 'LCD Original iPhone 11',
                'foto'        => 'assets-admin/img/Produk/lcd.jpg',
                'kategori'    => 'Sparepart',
                'harga'       => 650000,
                'stok'        => 3,
                'deskripsi'   => 'Unit LCD pengganti untuk iPhone 11 dengan tampilan jernih dan respons sentuh baik.',
            ],
            [
                'nama_produk' => 'Baterai Original Samsung A52',
                'foto'        => 'assets-admin/img/Produk/baterai.jpg',
                'kategori'    => 'Sparepart',
                'harga'       => 210000,
                'stok'        => 6,
                'deskripsi'   => 'Baterai pengganti untuk Samsung A52 untuk mengatasi baterai boros atau cepat drop.',
            ],
            [
                'nama_produk' => 'Earphone Kabel Type-C Hi-Res',
                'foto'        => 'assets-admin/img/Produk/earphone.jpg',
                'kategori'    => 'Audio & Lainnya',
                'harga'       => 75000,
                'stok'        => 10,
                'deskripsi'   => 'Earphone kabel konektor Type-C dengan kualitas suara jernih dan mic bawaan.',
            ],
            [
                'nama_produk' => 'TWS Bluetooth Wireless Pods',
                'foto'        => 'assets-admin/img/Produk/bluetoothwireless.jpg',
                'kategori'    => 'Audio & Lainnya',
                'harga'       => 185000,
                'stok'        => 5,
                'deskripsi'   => 'Earbud nirkabel Bluetooth lengkap dengan charging case ringkas untuk aktivitas harian.',
            ],

            [
                'nama_produk' => 'Kabel Data Lightning Iphone',
                'foto'        => 'assets-admin/img/Produk/kabel2.jpg',
                'kategori'    => 'Charger & Kabel',
                'harga'       => 380000,
                'stok'        => 2,
                'deskripsi'   => 'Kabel data Lightning untuk iPhone dengan kemampuan fast charging dan transfer data cepat.',
            ],
            [
                'nama_produk' => 'Powerbank 10.000mAh Slim',
                'foto'        => 'assets-admin/img/Produk/powerbank.jpg',
                'kategori'    => 'Charger & Kabel',
                'harga'       => 195000,
                'stok'        => 7,
                'deskripsi'   => 'Powerbank kapasitas 10.000mAh bodi tipis yang mudah dibawa bepergian.',
            ],
            [
                'nama_produk' => 'Mini Bluetooth Speaker Portable',
                'foto'        => 'assets-admin/img/Produk/speaker.jpg',
                'kategori'    => 'Audio & Lainnya',
                'harga'       => 20000,
                'stok'        => 25,
                'deskripsi'   => 'Speaker Bluetooth portabel dengan kualitas suara yang baik dan desain compact.',
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}
