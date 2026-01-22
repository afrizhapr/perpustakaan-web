@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-semibold mb-0">
                            <i class="bi bi-arrow-left-right text-success me-1"></i>
                            Detail Transaksi
                        </h4>
                        <span class="badge bg-light text-dark">
                            #{{ $transaksi->id }}
                        </span>
                    </div>

                    <hr>

                    {{-- Anggota --}}
                    <div class="mb-3">
                        <p class="text-muted mb-1">Anggota</p>
                        <h6 class="mb-0">{{ $transaksi->user->name }}</h6>
                        <small class="text-muted">
                            {{ $transaksi->user->nis }} • {{ $transaksi->user->kelas }} {{ $transaksi->user->jurusan }}
                        </small>
                    </div>

                    {{-- Buku --}}
                    <div class="mb-3">
                        <p class="text-muted mb-1">Buku</p>
                        <h6 class="mb-0">{{ $transaksi->buku->judul }}</h6>
                        <small class="text-muted">
                            {{ $transaksi->buku->pengarang }} • {{ $transaksi->buku->penerbit }} ({{ $transaksi->buku->tahun }})
                        </small>
                    </div>

                    {{-- Tanggal --}}
                    <div class="row mb-3">
                        <div class="col">
                            <p class="text-muted mb-1">Tanggal Pinjam</p>
                            <span class="fw-semibold">{{ $transaksi->tanggal_pinjam->format('d-m-Y') }}</span>
                        </div>
                        <div class="col">
                            <p class="text-muted mb-1">Tanggal Kembali</p>
                            @if($transaksi->tanggal_kembali)
                                <span class="fw-semibold">{{ $transaksi->tanggal_kembali->format('d-m-Y') }}</span>
                            @else
                                <span class="text-muted">Belum dikembalikan</span>
                            @endif
                        </div>
                    </div>

                    {{-- Lama Pinjam --}}
                    @php
                        $start = \Carbon\Carbon::parse($transaksi->tanggal_pinjam);
                        $end = $transaksi->tanggal_kembali ? \Carbon\Carbon::parse($transaksi->tanggal_kembali) : now();
                        $days = $start->diffInDays($end);
                        $isLate = $days > 7;
                    @endphp

                    <div class="mb-3">
                        <p class="text-muted mb-1">Durasi</p>
                        <span class="badge bg-{{ $isLate ? 'danger' : 'success' }}">
                            {{ $days }} hari
                        </span>
                        @if($isLate && !$transaksi->tanggal_kembali)
                            <span class="badge bg-danger ms-2">
                                Telat {{ $days - 7 }} hari
                            </span>
                        @endif
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <p class="text-muted mb-1">Status</p>
                        <span class="badge bg-{{ $transaksi->status === 'dipinjam' ? 'warning' : 'success' }}">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('transaksis.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('transaksis.edit', $transaksi->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
