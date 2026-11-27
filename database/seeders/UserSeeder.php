<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Pastikan model User dipanggil

class UserSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun Pelanggan
        User::create([
            'name' => 'Budi',
            'email' => 'pelanggan@asiaphone.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan', // Sesuaikan penulisan role dengan database-mu
        ]);

        // 2. Akun Karyawan
        User::create([
            'name' => 'Siti',
            'email' => 'karyawan@asiaphone.com',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
        ]);

        // 3. Akun Teknisi
        User::create([
            'name' => 'Agus',
            'email' => 'teknisi@asiaphone.com',
            'password' => Hash::make('password123'),
            'role' => 'teknisi',
        ]);
    }
}
