@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h4 class="fw-semibold mb-4">
                        <i class="bi bi-book text-success me-1"></i>
                        Detail Buku
                    </h4>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Kode Buku</div>
                        <div class="col-md-8 fw-semibold">{{ $buku->kode }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Judul</div>
                        <div class="col-md-8 fw-semibold">{{ $buku->judul }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Pengarang</div>
                        <div class="col-md-8">{{ $buku->pengarang }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Penerbit</div>
                        <div class="col-md-8">{{ $buku->penerbit }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Tahun</div>
                        <div class="col-md-8">{{ $buku->tahun }}</div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 text-muted">Status</div>
                        <div class="col-md-8">
                            <span class="badge bg-{{ $buku->status === 'Tersedia' ? 'success' : 'warning' }}">
                                {{ $buku->status }}
                            </span>
                        </div>
                    </div>

                    @if($buku->cover)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/covers/'.$buku->cover) }}"
                             class="img-fluid rounded shadow-sm"
                             style="max-height:300px;">
                    </div>
                    @endif

                    <div class="d-flex gap-2">
                        <a href="{{ route('bukus.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('bukus.edit',$buku->id) }}" class="btn btn-warning">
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
