<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pelanggan;

class UserSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun Karyawan & Teknisi
        User::create([
            'name' => 'Siti',
            'email' => 'karyawan@asiaphone.com',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
        ]);

        User::create([
            'name' => 'Agus',
            'email' => 'teknisi@asiaphone.com',
            'password' => Hash::make('password123'),
            'role' => 'teknisi',
        ]);

        // 2. Pelanggan 1 - Budi
        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'pelanggan@asiaphone.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);
        Pelanggan::create([
            'user_id' => $budi->id,
            'nomor_hp' => '081234567890',
            'status' => 'Aktif',
        ]);

        // 3. Pelanggan 2 - Rina
        $rina = User::create([
            'name' => 'Rina Wijaya',
            'email' => 'rina.wijaya@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);
        Pelanggan::create([
            'user_id' => $rina->id,
            'nomor_hp' => '081365412233',
            'status' => 'Aktif',
        ]);

        // 4. Pelanggan 3 - Dedi
        $dedi = User::create([
            'name' => 'Dedi Pratama',
            'email' => 'dedi.pratama@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);
        Pelanggan::create([
            'user_id' => $dedi->id,
            'nomor_hp' => '082170984411',
            'status' => 'Aktif',
        ]);

        // 5. Pelanggan 4 - Nadia
        $nadia = User::create([
            'name' => 'Nadia Safitri',
            'email' => 'nadia.safitri@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);
        Pelanggan::create([
            'user_id' => $nadia->id,
            'nomor_hp' => '085263119087',
            'status' => 'Aktif',
        ]);

        // 6. Pelanggan 5 - Andi
        $andi = User::create([
            'name' => 'Andi Saputra',
            'email' => 'andi.saputra@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);
        Pelanggan::create([
            'user_id' => $andi->id,
            'nomor_hp' => '081275438899',
            'status' => 'Aktif',
        ]);

        // 7. Pelanggan 6 - Melisa
        $melisa = User::create([
            'name' => 'Melisa Putri',
            'email' => 'melisa.putri@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);
        Pelanggan::create([
            'user_id' => $melisa->id,
            'nomor_hp' => '082284120045',
            'status' => 'Aktif',
        ]);

        // 8. Pelanggan 7 - Fajar
        $fajar = User::create([
            'name' => 'Fajar Nugroho',
            'email' => 'fajar.nugroho@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);
        Pelanggan::create([
            'user_id' => $fajar->id,
            'nomor_hp' => '085376192201',
            'status' => 'Aktif',
        ]);
    }
}
