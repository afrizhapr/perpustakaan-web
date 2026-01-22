@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">
        <i class="bi bi-speedometer2 text-success"></i> Dashboard Admin
    </h3>
    <p class="text-muted">Selamat datang kembali, {{ Auth::user()->name }}</p>
</div>

{{-- Statistik --}}
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Buku</p>
                    <h3 class="fw-bold mb-0">0</h3>
                </div>
                <div class="icon text-success fs-2">
                    <i class="bi bi-book"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Anggota</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\User::where('role', 'siswa')->count() }}
                    </h3>
                </div>
                <div class="icon text-success fs-2">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Buku Dipinjam</p>
                    <h3 class="fw-bold mb-0">0</h3>
                </div>
                <div class="icon text-warning fs-2">
                    <i class="bi bi-bookmark-plus"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Dikembalikan</p>
                    <h3 class="fw-bold mb-0">0</h3>
                </div>
                <div class="icon text-info fs-2">
                    <i class="bi bi-bookmark-check"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Quick Action --}}
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Quick Actions</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-3">
                <a href="{{ route('bukus.create') }}" class="btn btn-outline-success w-100">
                    <i class="bi bi-plus-circle"></i><br>
                    Tambah Buku
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('anggotas.create') }}" class="btn btn-outline-success w-100">
                    <i class="bi bi-person-plus"></i><br>
                    Tambah Anggota
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('transaksis.create') }}" class="btn btn-outline-success w-100">
                    <i class="bi bi-arrow-left-right"></i><br>
                    Transaksi
                </a>
            </div>

            <div class="col-md-3">
                <a href="#" class="btn btn-outline-success w-100">
                    <i class="bi bi-file-earmark-text"></i><br>
                    Laporan
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
