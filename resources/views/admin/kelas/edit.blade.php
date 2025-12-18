@extends('layouts.main')

@section('title', 'Edit Kelas')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Edit Kelas</h2>
            <p class="text-muted mb-0">Perbarui data kelas</p>
        </div>
        <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary" style="border-radius: 10px;">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body">
            <form action="{{ route('kelas.update', $kelas->id_kelas) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label class="form-label">ID Kelas</label>
                    <input type="text" value="{{ $kelas->id_kelas }}" class="form-control" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas', $kelas->kelas) }}" class="form-control @error('kelas') is-invalid @enderror" required>
                    @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                    <a href="{{ route('kelas.index') }}" class="btn btn-secondary ms-2" style="border-radius: 10px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

