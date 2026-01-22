@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h4 class="fw-semibold mb-4">
                        <i class="bi bi-person-badge text-success me-1"></i>
                        Detail Anggota
                    </h4>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">NIS</div>
                        <div class="col-md-8 fw-semibold">{{ $anggota->nis }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Nama</div>
                        <div class="col-md-8 fw-semibold">{{ $anggota->name }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Kelas</div>
                        <div class="col-md-8">
                            <span class="badge bg-success">Kelas {{ $anggota->kelas }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Jurusan</div>
                        <div class="col-md-8">
                            <span class="badge bg-secondary">{{ $anggota->jurusan }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Email</div>
                        <div class="col-md-8">{{ $anggota->email }}</div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 text-muted">Role</div>
                        <div class="col-md-8">
                            <span class="badge bg-{{ $anggota->role === 'admin' ? 'danger' : 'primary' }}">
                                {{ ucfirst($anggota->role) }}
                            </span>
                        </div>
                    </div>

                    {{-- Buku dipinjam --}}
                    <h6 class="fw-semibold mb-2">Buku Dipinjam</h6>

                    @php
                        $pinjaman = $anggota->transaksis()->where('status','dipinjam')->with('buku')->get();
                    @endphp

                    @if($pinjaman->count())
                        <ul class="list-group mb-4">
                            @foreach($pinjaman as $pinjam)
                            <li class="list-group-item">
                                <strong>{{ $pinjam->buku->judul }}</strong>
                                <br>
                                <small class="text-muted">
                                    Pinjam: {{ $pinjam->tanggal_pinjam->format('d-m-Y') }}
                                </small>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-4">Tidak ada buku yang dipinjam</p>
                    @endif

                    <div class="d-flex gap-2">
                        <a href="{{ route('anggotas.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('anggotas.edit', $anggota->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
