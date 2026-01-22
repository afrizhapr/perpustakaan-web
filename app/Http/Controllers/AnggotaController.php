<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Cek jika user bukan admin, redirect
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $search = $request->input('search');
        
        $anggotas = User::where('role', 'siswa')
            ->when($search, function($query) use ($search) {
                return $query->where('name', 'like', '%' . $search . '%')
                            ->orWhere('nis', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%')
                            ->orWhere('kelas', 'like', '%' . $search . '%')
                            ->orWhere('jurusan', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10);
        
        return view('admin.anggota.index', compact('anggotas', 'search'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        $request->validate([
            'nis' => 'required|unique:users|max:20',
            'name' => 'required|max:255',
            'kelas' => 'required|max:10',
            'jurusan' => 'required|max:50',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'nis' => $request->nis,
            'name' => $request->name,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        return redirect()->route('anggotas.index')
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function show(User $anggota)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        // Pastikan yang dilihat adalah siswa
        if ($anggota->role !== 'siswa') {
            abort(404);
        }
        
        return view('admin.anggota.show', compact('anggota'));
    }

    public function edit(User $anggota)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        if ($anggota->role !== 'siswa') {
            abort(404);
        }
        
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, User $anggota)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        if ($anggota->role !== 'siswa') {
            abort(404);
        }
        
        $request->validate([
            'nis' => 'required|max:20|unique:users,nis,' . $anggota->id,
            'name' => 'required|max:255',
            'kelas' => 'required|max:10',
            'jurusan' => 'required|max:50',
            'email' => 'required|email|max:255|unique:users,email,' . $anggota->id,
        ]);

        $data = $request->only(['nis', 'name', 'kelas', 'jurusan', 'email']);
        
        // Jika password diisi, update password
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8|confirmed',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);

        return redirect()->route('anggotas.index')
            ->with('success', 'Anggota berhasil diperbarui!');
    }

    public function destroy(User $anggota)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak.');
        }
        
        if ($anggota->role !== 'siswa') {
            abort(404);
        }
        
        $anggota->delete();

        return redirect()->route('anggotas.index')
            ->with('success', 'Anggota berhasil dihapus!');
    }
}