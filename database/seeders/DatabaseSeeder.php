<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
{
    $this->call([
        UserSeeder::class,
        BukuSeeder::class,
        TransaksiSeeder::class,
    ]);
        // Buat admin
        User::create([
            'nis' => 'ADMIN001',
            'name' => 'Admin Perpustakaan',
            'kelas' => 'Admin',
            'jurusan' => 'Admin',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // Buat contoh siswa
        User::create([
            'nis' => '2023001',
            'name' => 'Budi Santoso',
            'kelas' => '12',
            'jurusan' => 'RPL',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'siswa'
        ]);

        User::create([
            'nis' => '2023002',
            'name' => 'Siti Rahayu',
            'kelas' => '11',
            'jurusan' => 'TKJ',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'role' => 'siswa'
        ]);
    }
}