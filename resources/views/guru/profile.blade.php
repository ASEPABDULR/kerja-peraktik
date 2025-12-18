@extends('layouts.main')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Edit Profil</h2>
            <p class="text-muted mb-0">Perbarui informasi profil Anda</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius: 15px; max-width: 720px;">
        <div class="card-body">
            <form action="{{ route('guru.profile.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-12 text-center mb-3">
                    <label class="form-label d-block">Foto Profil Saat Ini</label>
                    @php
                        $photoPath = null;
                        if (!empty($guru->photo) && file_exists(public_path($guru->photo))) {
                            $photoPath = asset($guru->photo);
                        } elseif (file_exists(public_path('img/default-profile.png'))) {
                            $photoPath = asset('img/default-profile.png');
                        } else {
                            $photoPath = 'https://via.placeholder.com/150?text=No+Photo';
                        }
                    @endphp
                    <img src="{{ $photoPath }}" alt="Foto Profil" class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%;" id="previewFoto">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $guru->nama) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Foto Profil</label>
                    <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept=".jpg,.jpeg,.png">
                    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Maks 2MB, format jpg/png. Kosongkan jika tidak ingin mengubah foto.</small>
                </div>

                <hr class="my-3">

                <div class="col-md-6">
                    <label class="form-label text-muted">Kode Guru</label>
                    <div class="fw-semibold">{{ $guru->kodeguru }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">NIP</label>
                    <div>{{ $guru->nip }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Email</label>
                    <div>{{ $guru->email }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">No. HP</label>
                    <div>{{ $guru->nohp }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Tempat Lahir</label>
                    <div>{{ $guru->tempatlahir }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Tanggal Lahir</label>
                    <div>{{ \Carbon\Carbon::parse($guru->tanggallahir)->format('d/m/Y') }}</div>
                </div>
                <div class="col-md-12">
                    <label class="form-label text-muted">Alamat</label>
                    <div>{{ $guru->alamat }}</div>
                </div>

                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
