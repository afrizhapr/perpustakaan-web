@extends('layouts.app')

@section('content')
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card border-0 shadow-sm">
<div class="card-body">

<h4 class="fw-semibold mb-4">
    <i class="bi bi-arrow-left-right text-success me-1"></i>
    Edit Transaksi
</h4>

<form action="{{ route('transaksis.update',$transaksi->id) }}" method="POST">
@csrf @method('PUT')

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Anggota</label>
        <select class="form-select" name="user_id">
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $transaksi->user_id==$user->id?'selected':'' }}>
                    {{ $user->nis }} - {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Buku</label>
        <select class="form-select" name="buku_id">
            @foreach($bukus as $buku)
                <option value="{{ $buku->id }}" {{ $transaksi->buku_id==$buku->id?'selected':'' }}>
                    {{ $buku->judul }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Tanggal Pinjam</label>
        <input type="date" class="form-control" name="tanggal_pinjam"
               value="{{ $transaksi->tanggal_pinjam->format('Y-m-d') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="dipinjam" {{ $transaksi->status=='dipinjam'?'selected':'' }}>Dipinjam</option>
            <option value="dikembalikan" {{ $transaksi->status=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
        </select>
    </div>
</div>

<div class="mb-4" id="tanggal_kembali_group" style="display:none;">
    <label class="form-label">Tanggal Kembali</label>
    <input type="date" class="form-control" name="tanggal_kembali"
           value="{{ optional($transaksi->tanggal_kembali)->format('Y-m-d') }}">
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('transaksis.show',$transaksi->id) }}" class="btn btn-outline-secondary">Batal</a>
    <button class="btn btn-success"><i class="bi bi-save"></i> Update</button>
</div>

</form>
</div>
</div>

</div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded',()=>{
 const s=document.getElementById('status');
 const g=document.getElementById('tanggal_kembali_group');
 const toggle=()=>g.style.display=s.value==='dikembalikan'?'block':'none';
 toggle(); s.addEventListener('change',toggle);
});
</script>
@endsection
