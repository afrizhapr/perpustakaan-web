<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'nis' => 'ADMIN001',
            'name' => 'Administrator Perpustakaan',
            'kelas' => 'Admin',
            'jurusan' => 'Admin',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // Siswa/Siswi contoh
        $siswas = [
            [
                'nis' => '20230001',
                'name' => 'Ahmad Fauzi',
                'kelas' => '12',
                'jurusan' => 'RPL',
                'email' => 'ahmad@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230002',
                'name' => 'Budi Santoso',
                'kelas' => '11',
                'jurusan' => 'TKJ',
                'email' => 'budi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230003',
                'name' => 'Citra Dewi',
                'kelas' => '10',
                'jurusan' => 'MM',
                'email' => 'citra@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230004',
                'name' => 'Dedi Kurniawan',
                'kelas' => '12',
                'jurusan' => 'AKL',
                'email' => 'dedi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230005',
                'name' => 'Eka Putri',
                'kelas' => '11',
                'jurusan' => 'OTKP',
                'email' => 'eka@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230006',
                'name' => 'Fajar Ramadhan',
                'kelas' => '10',
                'jurusan' => 'BDP',
                'email' => 'fajar@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230007',
                'name' => 'Gita Ayu',
                'kelas' => '12',
                'jurusan' => 'RPL',
                'email' => 'gita@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230008',
                'name' => 'Hadi Prasetyo',
                'kelas' => '11',
                'jurusan' => 'TKJ',
                'email' => 'hadi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230009',
                'name' => 'Indah Permata',
                'kelas' => '10',
                'jurusan' => 'MM',
                'email' => 'indah@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
            [
                'nis' => '20230010',
                'name' => 'Joko Widodo',
                'kelas' => '12',
                'jurusan' => 'AKL',
                'email' => 'joko@example.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa'
            ],
        ];

        foreach ($siswas as $siswa) {
            User::create($siswa);
        }
    }
}