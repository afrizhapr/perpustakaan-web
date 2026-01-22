<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('home');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // BUKU
    Route::get('/bukus', [BukuController::class, 'index'])->name('bukus.index');
    Route::get('/bukus/{buku}', [BukuController::class, 'show'])->name('bukus.show');
    
    // ANGGOTA
    Route::get('/anggotas', [AnggotaController::class, 'index'])->name('anggotas.index');
    Route::get('/anggotas/{anggota}', [AnggotaController::class, 'show'])->name('anggotas.show');
    
    // Halaman untuk admin saja (manual check di controller)
    Route::prefix('admin')->group(function () {
        Route::get('/bukus/create', [BukuController::class, 'create'])->name('bukus.create');
        Route::post('/bukus', [BukuController::class, 'store'])->name('bukus.store');
        Route::get('/bukus/{buku}/edit', [BukuController::class, 'edit'])->name('bukus.edit');
        Route::put('/bukus/{buku}', [BukuController::class, 'update'])->name('bukus.update');
        Route::delete('/bukus/{buku}', [BukuController::class, 'destroy'])->name('bukus.destroy');
        
        Route::get('/anggotas/create', [AnggotaController::class, 'create'])->name('anggotas.create');
        Route::post('/anggotas', [AnggotaController::class, 'store'])->name('anggotas.store');
        Route::get('/anggotas/{anggota}/edit', [AnggotaController::class, 'edit'])->name('anggotas.edit');
        Route::put('/anggotas/{anggota}', [AnggotaController::class, 'update'])->name('anggotas.update');
        Route::delete('/anggotas/{anggota}', [AnggotaController::class, 'destroy'])->name('anggotas.destroy');
    });
    
// Dalam group admin
Route::get('/transaksis', [TransaksiController::class, 'index'])->name('transaksis.index');
Route::get('/transaksis/create', [TransaksiController::class, 'create'])->name('transaksis.create');
Route::post('/transaksis', [TransaksiController::class, 'store'])->name('transaksis.store');
Route::get('/transaksis/{transaksi}', [TransaksiController::class, 'show'])->name('transaksis.show');
Route::get('/transaksis/{transaksi}/edit', [TransaksiController::class, 'edit'])->name('transaksis.edit');
Route::put('/transaksis/{transaksi}', [TransaksiController::class, 'update'])->name('transaksis.update');
Route::delete('/transaksis/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksis.destroy');

// Dalam group siswa
Route::get('/peminjaman', [TransaksiController::class, 'peminjaman'])->name('peminjaman');
Route::post('/peminjaman', [TransaksiController::class, 'storePeminjaman'])->name('peminjaman.store');
Route::get('/pengembalian', [TransaksiController::class, 'pengembalian'])->name('pengembalian');
Route::post('/pengembalian/{transaksi}', [TransaksiController::class, 'updatePengembalian'])->name('pengembalian.update');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});