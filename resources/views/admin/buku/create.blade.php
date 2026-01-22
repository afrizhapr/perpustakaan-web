@extends('layouts.app')

@section('content')

<div class="card-main">

<h4 class="fw-bold mb-4">Tambah Buku</h4>

<form action="{{ route('bukus.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label">Kode</label>
        <input class="form-control" name="kode">
    </div>

    <div class="col-md-6">
        <label class="form-label">Judul</label>
        <input class="form-control" name="judul">
    </div>

    <div class="col-md-6">
        <label class="form-label">Pengarang</label>
        <input class="form-control" name="pengarang">
    </div>

    <div class="col-md-6">
        <label class="form-label">Penerbit</label>
        <input class="form-control" name="penerbit">
    </div>

    <div class="col-md-6">
        <label class="form-label">Tahun</label>
        <input type="number" class="form-control" name="tahun">
    </div>

    <div class="col-md-6">
        <label class="form-label">Cover</label>
        <input type="file" class="form-control" name="cover">
    </div>
</div>

<div class="text-end mt-4">
    <button class="btn btn-primary">Save Book</button>
</div>

</form>
</div>

@endsection
