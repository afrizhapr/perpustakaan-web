@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">
        <i class="bi bi-arrow-left-right text-success"></i> Data Transaksi
    </h3>
    <a href="{{ route('transaksis.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Transaksi Baru
    </a>
</div>

{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Cari</label>
                <input type="text" name="search" class="form-control"
                       placeholder="Nama anggota / buku"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-success w-100">
                    <i class="bi bi-filter"></i> Terapkan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-body p-0">
        @if($transaksis->count())
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Pinjam</th>
                            <th>Kembali</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $i => $t)
                        <tr>
                            <td>{{ $transaksis->firstItem() + $i }}</td>
                            <td>
                                <strong>{{ $t->user->nis }}</strong><br>
                                <small class="text-muted">{{ $t->user->name }}</small>
                            </td>
                            <td>
                                <strong>{{ $t->buku->kode }}</strong><br>
                                <small class="text-muted">{{ $t->buku->judul }}</small>
                            </td>
                            <td>{{ $t->tanggal_pinjam->format('d-m-Y') }}</td>
                            <td>
                                {{ $t->tanggal_kembali
                                    ? $t->tanggal_kembali->format('d-m-Y')
                                    : '-' }}
                            </td>
                            <td>
                                @php
                                    $days = \Carbon\Carbon::parse($t->tanggal_pinjam)
                                        ->diffInDays($t->tanggal_kembali ?? now());
                                @endphp
                                <span class="badge {{ $days > 7 ? 'bg-danger' : 'bg-info' }}">
                                    {{ $days }} hari
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $t->status=='dipinjam'?'bg-warning text-dark':'bg-success' }}">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transaksis.show',$t->id) }}" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('transaksis.edit',$t->id) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('transaksis.destroy',$t->id) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Hapus transaksi?')">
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
                {{ $transaksis->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-arrow-left-right fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada transaksi</p>
            </div>
        @endif
    </div>
</div>

@endsection
