<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run()
    {
        $bukus = [
            [
                'kode' => 'B001',
                'judul' => 'Pemrograman Web dengan Laravel',
                'pengarang' => 'Ahmad Fauzi',
                'penerbit' => 'Informatika',
                'tahun' => 2023,
            ],
            [
                'kode' => 'B002',
                'judul' => 'Belajar Database MySQL',
                'pengarang' => 'Budi Santoso',
                'penerbit' => 'Gramedia',
                'tahun' => 2022,
            ],
            [
                'kode' => 'B003',
                'judul' => 'Algoritma dan Struktur Data',
                'pengarang' => 'Cici Wijaya',
                'penerbit' => 'Erlangga',
                'tahun' => 2021,
            ],
            [
                'kode' => 'B004',
                'judul' => 'Basis Data Terdistribusi',
                'pengarang' => 'Dedi Kurniawan',
                'penerbit' => 'Andi Offset',
                'tahun' => 2020,
            ],
            [
                'kode' => 'B005',
                'judul' => 'Jaringan Komputer',
                'pengarang' => 'Eka Putra',
                'penerbit' => 'Media Kita',
                'tahun' => 2023,
            ],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }
    }
}