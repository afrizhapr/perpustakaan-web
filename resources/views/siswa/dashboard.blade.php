@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">
         Halo, {{ Auth::user()->name }}
        </h3>
        <p class="text-muted mb-0">Selamat datang di Dashboard Perpustakaan</p>
    </div>

    {{-- Info Cards --}}
    <div class="row g-4 mb-4">

        {{-- Profil --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">
                        <i class="bi bi-person-badge me-1 text-primary"></i> Profil Siswa
                    </h5>

                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th width="35%" class="text-muted">NIS</th>
                            <td>{{ Auth::user()->nis }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Nama</th>
                            <td>{{ Auth::user()->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Kelas</th>
                            <td>{{ Auth::user()->kelas }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Jurusan</th>
                            <td>{{ Auth::user()->jurusan }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Email</th>
                            <td>{{ Auth::user()->email }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Buku Dipinjam --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="bi bi-bookmark-check fs-1 text-warning mb-3"></i>
                    <h5 class="fw-semibold">Buku Dipinjam</h5>
                    <p class="text-muted mb-3">
                        Kamu belum meminjam buku
                    </p>
                    <a href="#" class="btn btn-primary px-4">
                        <i class="bi bi-book-plus me-1"></i> Pinjam Buku
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Menu --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-semibold mb-4">
                <i class="bi bi-grid me-1"></i> Menu Perpustakaan
            </h5>

            <div class="row g-3">

                <div class="col-md-3">
                    <a href="#" class="card text-center border-0 shadow-sm h-100 text-decoration-none">
                        <div class="card-body">
                            <i class="bi bi-book-plus fs-2 text-primary"></i>
                            <p class="mt-2 mb-0 fw-semibold text-dark">Peminjaman</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="#" class="card text-center border-0 shadow-sm h-100 text-decoration-none">
                        <div class="card-body">
                            <i class="bi bi-bookmark-check fs-2 text-success"></i>
                            <p class="mt-2 mb-0 fw-semibold text-dark">Pengembalian</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="#" class="card text-center border-0 shadow-sm h-100 text-decoration-none">
                        <div class="card-body">
                            <i class="bi bi-search fs-2 text-info"></i>
                            <p class="mt-2 mb-0 fw-semibold text-dark">Cari Buku</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="#" class="card text-center border-0 shadow-sm h-100 text-decoration-none">
                        <div class="card-body">
                            <i class="bi bi-clock-history fs-2 text-secondary"></i>
                            <p class="mt-2 mb-0 fw-semibold text-dark">Riwayat</p>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
