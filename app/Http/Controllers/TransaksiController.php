<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ========== ADMIN: CRUD TRANSAKSI ==========
    
    public function index(Request $request)
    {
        // Cek jika bukan admin
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $search = $request->input('search');
        $status = $request->input('status');
        
        $transaksis = Transaksi::with(['user', 'buku'])
            ->when($search, function($query) use ($search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('nis', 'like', '%' . $search . '%');
                })->orWhereHas('buku', function($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                      ->orWhere('kode', 'like', '%' . $search . '%');
                });
            })
            ->when($status, function($query) use ($status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);
        
        return view('admin.transaksi.index', compact('transaksis', 'search', 'status'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $users = User::where('role', 'siswa')->orderBy('name')->get();
        $bukus = Buku::whereDoesntHave('transaksis', function($query) {
            $query->where('status', 'dipinjam');
        })->orderBy('judul')->get();
        
        return view('admin.transaksi.create', compact('users', 'bukus'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        // Cek apakah buku sudah dipinjam
        $bukuDipinjam = Transaksi::where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->exists();
            
        if ($bukuDipinjam && $request->status == 'dipinjam') {
            return back()->with('error', 'Buku ini sedang dipinjam!')->withInput();
        }

        Transaksi::create($request->all());

        return redirect()->route('transaksis.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function show(Transaksi $transaksi)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $users = User::where('role', 'siswa')->orderBy('name')->get();
        $bukus = Buku::orderBy('judul')->get();
        
        return view('admin.transaksi.edit', compact('transaksi', 'users', 'bukus'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        // Cek apakah buku sudah dipinjam (kecuali transaksi ini)
        if ($request->status == 'dipinjam' && $request->buku_id != $transaksi->buku_id) {
            $bukuDipinjam = Transaksi::where('buku_id', $request->buku_id)
                ->where('status', 'dipinjam')
                ->where('id', '!=', $transaksi->id)
                ->exists();
                
            if ($bukuDipinjam) {
                return back()->with('error', 'Buku ini sedang dipinjam!')->withInput();
            }
        }

        $transaksi->update($request->all());

        return redirect()->route('transaksis.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaksi $transaksi)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $transaksi->delete();

        return redirect()->route('transaksis.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

    // ========== SISWA: PEMINJAMAN & PENGEMBALIAN ==========
    
    public function peminjaman()
    {
        if (auth()->user()->role !== 'siswa') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        // Ambil buku yang tersedia (tidak dipinjam)
        $bukus = Buku::whereDoesntHave('transaksis', function($query) {
            $query->where('status', 'dipinjam');
        })->orderBy('judul')->get();
        
        return view('siswa.peminjaman', compact('bukus'));
    }

    public function storePeminjaman(Request $request)
    {
        if (auth()->user()->role !== 'siswa') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
        ]);

        // Cek apakah buku sudah dipinjam
        $bukuDipinjam = Transaksi::where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->exists();
            
        if ($bukuDipinjam) {
            return back()->with('error', 'Buku ini sedang dipinjam!');
        }

        Transaksi::create([
            'user_id' => auth()->id(),
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam',
        ]);

        return redirect()->route('peminjaman')
            ->with('success', 'Buku berhasil dipinjam!');
    }

    public function pengembalian()
    {
        if (auth()->user()->role !== 'siswa') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        // Ambil buku yang sedang dipinjam oleh user ini
        $transaksis = Transaksi::with('buku')
            ->where('user_id', auth()->id())
            ->where('status', 'dipinjam')
            ->get();
        
        return view('siswa.pengembalian', compact('transaksis'));
    }

    public function updatePengembalian(Request $request, Transaksi $transaksi)
    {
        if (auth()->user()->role !== 'siswa') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        // Pastikan transaksi milik user ini
        if ($transaksi->user_id !== auth()->id()) {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $transaksi->update([
            'tanggal_kembali' => now(),
            'status' => 'dikembalikan',
        ]);

        return redirect()->route('pengembalian')
            ->with('success', 'Buku berhasil dikembalikan!');
    }
}   