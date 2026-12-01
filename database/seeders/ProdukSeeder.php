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
                'foto'        => null,
                'kategori'    => 'Casing & Pelindung',
                'harga'       => 45000,
                'stok'        => 12,
            ],
            [
                'nama_produk' => 'Adaptor Charger 20W Type-C',
                'foto'        => null,
                'kategori'    => 'Charger & Kabel',
                'harga'       => 120000,
                'stok'        => 2,
            ],
            [
                'nama_produk' => 'Tempered Glass Samsung S23',
                'foto'        => null,
                'kategori'    => 'Casing & Pelindung',
                'harga'       => 35000,
                'stok'        => 8,
            ],
            [
                'nama_produk' => 'Kabel Data Type-C Fast Charging',
                'foto'        => null,
                'kategori'    => 'Charger & Kabel',
                'harga'       => 25000,
                'stok'        => 24,
            ],
            [
                'nama_produk' => 'Softcase Silicone iPhone 14',
                'foto'        => null,
                'kategori'    => 'Casing & Pelindung',
                'harga'       => 50000,
                'stok'        => 15,
            ],
            [
                'nama_produk' => 'LCD Original iPhone 11',
                'foto'        => null,
                'kategori'    => 'Sparepart',
                'harga'       => 650000,
                'stok'        => 3,
            ],
            [
                'nama_produk' => 'Baterai Original Samsung A52',
                'foto'        => null,
                'kategori'    => 'Sparepart',
                'harga'       => 210000,
                'stok'        => 6,
            ],
            [
                'nama_produk' => 'Earphone Kabel Type-C Hi-Res',
                'foto'        => null,
                'kategori'    => 'Audio & Lainnya',
                'harga'       => 75000,
                'stok'        => 10,
            ],
            [
                'nama_produk' => 'TWS Bluetooth Wireless Pods',
                'foto'        => null,
                'kategori'    => 'Audio & Lainnya',
                'harga'       => 185000,
                'stok'        => 5,
            ],
            [
                'nama_produk' => 'Powerbank 10.000mAh Slim',
                'foto'        => null,
                'kategori'    => 'Charger & Kabel',
                'harga'       => 195000,
                'stok'        => 7,
            ],
            [
                'nama_produk' => 'LCD Touchscreen Oppo A54 Original',
                'foto'        => null,
                'kategori'    => 'Sparepart',
                'harga'       => 380000,
                'stok'        => 2,
            ],
            [
                'nama_produk' => 'OTG Adapter Type-C to USB 3.0',
                'foto'        => null,
                'kategori'    => 'Audio & Lainnya',
                'harga'       => 20000,
                'stok'        => 25,
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}
