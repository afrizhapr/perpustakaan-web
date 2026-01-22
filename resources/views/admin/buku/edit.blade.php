@extends('layouts.app')

@section('content')

<div class="content-card">

    {{-- Header --}}
    <div class="d-flex align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-pencil-square me-2"></i> Edit Buku
        </h4>
    </div>

    <form action="{{ route('bukus.update',$buku->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kode Buku</label>
                <input class="form-control" name="kode"
                       value="{{ old('kode',$buku->kode) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input class="form-control" name="judul"
                       value="{{ old('judul',$buku->judul) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Pengarang</label>
                <input class="form-control" name="pengarang"
                       value="{{ old('pengarang',$buku->pengarang) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Penerbit</label>
                <input class="form-control" name="penerbit"
                       value="{{ old('penerbit',$buku->penerbit) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Tahun Terbit</label>
                <input type="number" class="form-control" name="tahun"
                       value="{{ old('tahun',$buku->tahun) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <input class="form-control" value="{{ $buku->status }}" readonly>
            </div>

        </div>

        <hr class="my-4">

        {{-- Cover --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Cover Buku</label>
            <input type="file" class="form-control" name="cover">

            @if($buku->cover)
                <div class="mt-3 d-flex align-items-center gap-3">
                    <img src="{{ asset('storage/covers/'.$buku->cover) }}"
                         class="rounded shadow-sm"
                         style="height:120px">

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="hapus_cover">
                        <label class="form-check-label">
                            Hapus cover
                        </label>
                    </div>
                </div>
            @endif
        </div>

        {{-- Action --}}
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('bukus.show',$buku->id) }}"
               class="btn btn-outline-secondary">
                Batal
            </a>
            <button class="btn btn-success">
                <i class="bi bi-save"></i> Update Buku
            </button>
        </div>

    </form>

</div>

@endsection
