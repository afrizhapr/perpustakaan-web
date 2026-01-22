<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Buku;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    public function run()
    {
        // Kosongkan tabel transaksi
        Transaksi::truncate();
        
        // Ambil 5 siswa pertama
        $siswas = User::where('role', 'siswa')->take(5)->get();
        
        // Ambil 3 buku pertama
        $bukus = Buku::take(3)->get();
        
        // Data transaksi contoh
        $transaksis = [];
        
        // Transaksi 1: Buku dipinjam
        $transaksis[] = [
            'user_id' => $siswas[0]->id,
            'buku_id' => $bukus[0]->id,
            'tanggal_pinjam' => Carbon::now()->subDays(5),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ];
        
        // Transaksi 2: Buku dipinjam
        $transaksis[] = [
            'user_id' => $siswas[1]->id,
            'buku_id' => $bukus[1]->id,
            'tanggal_pinjam' => Carbon::now()->subDays(3),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ];
        
        // Transaksi 3: Sudah dikembalikan
        $transaksis[] = [
            'user_id' => $siswas[2]->id,
            'buku_id' => $bukus[2]->id,
            'tanggal_pinjam' => Carbon::now()->subDays(10),
            'tanggal_kembali' => Carbon::now()->subDays(3),
            'status' => 'dikembalikan',
        ];
        
        // Transaksi 4: Sudah dikembalikan (telat)
        $transaksis[] = [
            'user_id' => $siswas[3]->id,
            'buku_id' => $bukus[0]->id,
            'tanggal_pinjam' => Carbon::now()->subDays(15),
            'tanggal_kembali' => Carbon::now()->subDays(5),
            'status' => 'dikembalikan',
        ];
        
        // Transaksi 5: Sudah dikembalikan (tepat waktu)
        $transaksis[] = [
            'user_id' => $siswas[4]->id,
            'buku_id' => $bukus[1]->id,
            'tanggal_pinjam' => Carbon::now()->subDays(12),
            'tanggal_kembali' => Carbon::now()->subDays(5),
            'status' => 'dikembalikan',
        ];
        
        foreach ($transaksis as $transaksi) {
            Transaksi::create($transaksi);
        }
    }
}