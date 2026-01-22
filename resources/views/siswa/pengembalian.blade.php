@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-bookmark-check"></i> Pengembalian Buku</h2>
            <p class="text-muted">Buku yang sedang Anda pinjam</p>
        </div>
    </div>

    <div class="row">
        @if($transaksis->count() > 0)
            @foreach($transaksis as $transaksi)
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $transaksi->buku->judul }}</h5>
                            <p class="card-text">
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> {{ $transaksi->buku->pengarang }}<br>
                                    <i class="bi bi-calendar"></i> Pinjam: {{ $transaksi->tanggal_pinjam->format('d-m-Y') }}<br>
                                    <i class="bi bi-clock"></i> 
                                    @php
                                        $days = \Carbon\Carbon::parse($transaksi->tanggal_pinjam)->diffInDays(now());
                                    @endphp
                                    Telah dipinjam: {{ $days }} hari
                                </small>
                            </p>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                                Tenggat pengembalian: 
                                {{ \Carbon\Carbon::parse($transaksi->tanggal_pinjam)->addDays(7)->format('d-m-Y') }}
                            </div>
                            <form action="{{ route('pengembalian.update', $transaksi->id) }}" method="POST">
                                @csrf
                                @method('POST')
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-bookmark-check"></i> Kembalikan Buku
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-bookmark-check display-1 text-muted"></i>
                        <h4 class="text-muted mt-3">Tidak ada buku yang dipinjam</h4>
                        <p class="text-muted">Anda belum meminjam buku</p>
                        <a href="{{ route('peminjaman') }}" class="btn btn-primary">
                            <i class="bi bi-bookmark-plus"></i> Pinjam Buku
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection