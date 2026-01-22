<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'judul',
        'pengarang',
        'penerbit',
        'tahun',
        'cover'
    ];

    // Relationship dengan transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Accessor untuk status
    public function getStatusAttribute()
    {
        // Cek apakah buku sedang dipinjam
        $dipinjam = $this->transaksis()
            ->where('status', 'dipinjam')
            ->exists();
        
        return $dipinjam ? 'Dipinjam' : 'Tersedia';
    }
}