@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">
        <i class="bi bi-book text-success"></i> Data Buku
    </h3>

    @if(Auth::user()->role === 'admin')
        <a href="{{ route('bukus.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </a>
    @endif
</div>

{{-- Search --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Cari judul, pengarang, penerbit...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-success w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-body p-0">
        @if($bukus->count())
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bukus as $i => $buku)
                        <tr>
                            <td>{{ $bukus->firstItem() + $i }}</td>
                            <td class="fw-semibold">{{ $buku->kode }}</td>
                            <td>
                                {{ $buku->judul }}<br>
                                @if($buku->cover)
                                    <small class="text-muted">
                                        <i class="bi bi-image"></i> Ada cover
                                    </small>
                                @endif
                            </td>
                            <td>{{ $buku->pengarang }}</td>
                            <td>{{ $buku->penerbit }}</td>
                            <td>{{ $buku->tahun }}</td>
                            <td>
                                <span class="badge {{ $buku->status === 'Tersedia' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $buku->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('bukus.show', $buku->id) }}" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('bukus.edit', $buku->id) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('bukus.destroy', $buku->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Hapus buku ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $bukus->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-book text-muted fs-1"></i>
                <p class="mt-2 text-muted">Belum ada data buku</p>
            </div>
        @endif
    </div>
</div>

@endsection
