@extends('layouts.main')

@section('title', 'Edit Guru')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Edit Guru</h2>
            <p class="text-muted mb-0">Perbarui data guru</p>
        </div>
        <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary" style="border-radius: 10px;">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body">
            <form action="{{ route('guru.update', $guru->kodeguru) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label class="form-label">Kode Guru</label>
                    <input type="text" name="kodeguru" value="{{ old('kodeguru', $guru->kodeguru) }}" class="form-control @error('kodeguru') is-invalid @enderror" required>
                    @error('kodeguru') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $guru->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $guru->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="nohp" value="{{ old('nohp', $guru->nohp) }}" class="form-control @error('nohp') is-invalid @enderror" required>
                    @error('nohp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempatlahir" value="{{ old('tempatlahir', $guru->tempatlahir) }}" class="form-control @error('tempatlahir') is-invalid @enderror" required>
                    @error('tempatlahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggallahir" value="{{ old('tanggallahir', $guru->tanggallahir?->format('Y-m-d')) }}" class="form-control @error('tanggallahir') is-invalid @enderror" required>
                    @error('tanggallahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $guru->alamat) }}" class="form-control @error('alamat') is-invalid @enderror" required>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip', $guru->nip) }}" class="form-control @error('nip') is-invalid @enderror" required>
                    @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Isi jika ingin mengganti password">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                    <a href="{{ route('guru.index') }}" class="btn btn-secondary ms-2" style="border-radius: 10px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

