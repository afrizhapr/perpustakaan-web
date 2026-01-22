<?php

namespace App\Http\Controllers;

use App\Models\Buku;  // Pastikan ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $bukus = Buku::when($search, function($query) use ($search) {
            return $query->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('pengarang', 'like', '%' . $search . '%')
                        ->orWhere('penerbit', 'like', '%' . $search . '%')
                        ->orWhere('kode', 'like', '%' . $search . '%');
        })
        ->latest()
        ->paginate(10);
        
        return view('admin.buku.index', compact('bukus', 'search'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:bukus|max:20',
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:100',
            'penerbit' => 'required|max:100',
            'tahun' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {
            $cover = $request->file('cover');
            $coverName = time() . '_' . $cover->getClientOriginalName();
            $cover->storeAs('public/covers', $coverName);
            $data['cover'] = $coverName;
        }

        Buku::create($data);

        return redirect()->route('bukus.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Buku $buku)
    {
        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kode' => 'required|max:20|unique:bukus,kode,' . $buku->id,
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:100',
            'penerbit' => 'required|max:100',
            'tahun' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {
            // Hapus cover lama jika ada
            if ($buku->cover && Storage::exists('public/covers/' . $buku->cover)) {
                Storage::delete('public/covers/' . $buku->cover);
            }

            $cover = $request->file('cover');
            $coverName = time() . '_' . $cover->getClientOriginalName();
            $cover->storeAs('public/covers', $coverName);
            $data['cover'] = $coverName;
        }

        $buku->update($data);

        return redirect()->route('bukus.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        // Hapus cover jika ada
        if ($buku->cover && Storage::exists('public/covers/' . $buku->cover)) {
            Storage::delete('public/covers/' . $buku->cover);
        }

        $buku->delete();

        return redirect()->route('bukus.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}