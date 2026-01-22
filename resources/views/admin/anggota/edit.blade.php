@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h4 class="fw-semibold mb-4">
                        <i class="bi bi-pencil-square text-success me-1"></i>
                        Edit Anggota
                    </h4>

                    <form action="{{ route('anggotas.update', $anggota->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">NIS</label>
                                <input type="text" class="form-control @error('nis') is-invalid @enderror"
                                       name="nis" value="{{ old('nis',$anggota->nis) }}">
                                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name',$anggota->name) }}">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kelas</label>
                                <select class="form-select @error('kelas') is-invalid @enderror" name="kelas">
                                    <option value="">Pilih Kelas</option>
                                    @foreach(['10','11','12'] as $k)
                                        <option value="{{ $k }}" {{ old('kelas',$anggota->kelas)==$k?'selected':'' }}>
                                            Kelas {{ $k }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jurusan</label>
                                <select class="form-select @error('jurusan') is-invalid @enderror" name="jurusan">
                                    @foreach(['RPL','TKJ','MM','AKL','OTKP','BDP'] as $j)
                                        <option value="{{ $j }}" {{ old('jurusan',$anggota->jurusan)==$j?'selected':'' }}>
                                            {{ $j }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email',$anggota->email) }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <hr>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Password Baru</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       name="password">
                                <small class="text-muted">Kosongkan jika tidak diubah</small>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" name="password_confirmation">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('anggotas.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                            <button class="btn btn-success">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
