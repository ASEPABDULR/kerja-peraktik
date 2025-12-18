@extends('layouts.main')

@section('title', 'Edit Mapel')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Edit Mapel</h2>
            <p class="text-muted mb-0">Perbarui data mata pelajaran</p>
        </div>
        <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary" style="border-radius: 10px;">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body">
            <form action="{{ route('mapel.update', $mapel->kodemapel) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label class="form-label">Kode Mapel</label>
                    <input type="number" value="{{ $mapel->kodemapel }}" class="form-control" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Mapel</label>
                    <input type="text" name="namamapel" value="{{ old('namamapel', $mapel->namamapel) }}" class="form-control @error('namamapel') is-invalid @enderror" required>
                    @error('namamapel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                    <a href="{{ route('mapel.index') }}" class="btn btn-secondary ms-2" style="border-radius: 10px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

