@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-2">
    <h3 class="fw-bold">
        <i class="bi bi-people text-success"></i> Data Anggota
    </h3>
    <a href="{{ route('anggotas.create') }}" class="btn btn-success">
        <i class="bi bi-person-plus"></i> Tambah Anggota
    </a>
</div>
<p class="text-muted mb-4">Total {{ $anggotas->total() }} anggota</p>

{{-- Search --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Cari NIS, nama, kelas, jurusan...">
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
        @if($anggotas->count())
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($anggotas as $i => $a)
                        <tr>
                            <td>{{ $anggotas->firstItem() + $i }}</td>
                            <td class="fw-semibold">{{ $a->nis }}</td>
                            <td>{{ $a->name }}</td>
                            <td><span class="badge bg-info">Kelas {{ $a->kelas }}</span></td>
                            <td><span class="badge bg-secondary">{{ $a->jurusan }}</span></td>
                            <td>{{ $a->email }}</td>
                            <td>
                                @php
                                    $pinjam = $a->transaksis()->where('status','dipinjam')->count();
                                @endphp
                                <span class="badge {{ $pinjam ? 'bg-warning text-dark':'bg-success' }}">
                                    {{ $pinjam }} dipinjam
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('anggotas.show',$a->id) }}" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('anggotas.edit',$a->id) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('anggotas.destroy',$a->id) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Hapus anggota?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $anggotas->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-people fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada anggota</p>
            </div>
        @endif
    </div>
</div>

@endsection
