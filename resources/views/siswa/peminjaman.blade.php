@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-bookmark-plus"></i> Peminjaman Buku</h2>
            <p class="text-muted">Pilih buku yang ingin dipinjam</p>
        </div>
    </div>

    <div class="row">
        @if($bukus->count() > 0)
            @foreach($bukus as $buku)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $buku->judul }}</h5>
                            <p class="card-text">
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> {{ $buku->pengarang }}<br>
                                    <i class="bi bi-building"></i> {{ $buku->penerbit }}<br>
                                    <i class="bi bi-calendar"></i> {{ $buku->tahun }}<br>
                                    <i class="bi bi-tag"></i> Kode: {{ $buku->kode }}
                                </small>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Tersedia</span>
                                <form action="{{ route('peminjaman.store') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="bi bi-bookmark-plus"></i> Pinjam
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-book display-1 text-muted"></i>
                        <h4 class="text-muted mt-3">Tidak ada buku yang tersedia</h4>
                        <p class="text-muted">Semua buku sedang dipinjam</p>
                        <a href="{{ route('bukus.index') }}" class="btn btn-secondary">
                            <i class="bi bi-search"></i> Lihat Semua Buku
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection