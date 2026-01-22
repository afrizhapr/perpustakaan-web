@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-plus-circle"></i> Transaksi Baru
                    </h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('transaksis.store') }}" method="POST">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="user_id" class="form-label">Anggota <span class="text-danger">*</span></label>
                                <select class="form-control @error('user_id') is-invalid @enderror" 
                                        id="user_id" name="user_id" required>
                                    <option value="">Pilih Anggota</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->nis }} - {{ $user->name }} ({{ $user->kelas }} {{ $user->jurusan }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="buku_id" class="form-label">Buku <span class="text-danger">*</span></label>
                                <select class="form-control @error('buku_id') is-invalid @enderror" 
                                        id="buku_id" name="buku_id" required>
                                    <option value="">Pilih Buku</option>
                                    @foreach($bukus as $buku)
                                        <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                            {{ $buku->kode }} - {{ $buku->judul }} ({{ $buku->status }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('buku_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror" 
                                       id="tanggal_pinjam" name="tanggal_pinjam" 
                                       value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                                @error('tanggal_pinjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="dikembalikan" {{ old('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3" id="tanggal_kembali_group">
                            <div class="col-md-6">
                                <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                                       id="tanggal_kembali" name="tanggal_kembali" 
                                       value="{{ old('tanggal_kembali') }}">
                                @error('tanggal_kembali')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('transaksis.index') }}" class="btn btn-secondary me-md-2">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const tanggalKembaliGroup = document.getElementById('tanggal_kembali_group');
        const tanggalKembaliInput = document.getElementById('tanggal_kembali');
        
        function toggleTanggalKembali() {
            if (statusSelect.value === 'dikembalikan') {
                tanggalKembaliGroup.style.display = 'block';
                tanggalKembaliInput.required = true;
                if (!tanggalKembaliInput.value) {
                    tanggalKembaliInput.value = '{{ date("Y-m-d") }}';
                }
            } else {
                tanggalKembaliGroup.style.display = 'none';
                tanggalKembaliInput.required = false;
                tanggalKembaliInput.value = '';
            }
        }
        
        // Initial state
        toggleTanggalKembali();
        
        // Change event
        statusSelect.addEventListener('change', toggleTanggalKembali);
    });
</script>

<style>
    #tanggal_kembali_group {
        display: none;
    }
</style>
@endsection