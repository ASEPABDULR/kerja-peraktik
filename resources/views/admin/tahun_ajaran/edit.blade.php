@extends('layouts.main')

@section('title', 'Edit Tahun Ajaran')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Edit Tahun Ajaran</h2>
            <p class="text-muted mb-0">Perbarui data tahun ajaran</p>
        </div>
        <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-outline-secondary" style="border-radius: 10px;">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px; max-width: 720px;">
        <div class="card-body">
            <form action="{{ route('tahun-ajaran.update', $tahunAjaran->id) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <label class="form-label">Tahun</label>
                    <input type="text" name="tahun" value="{{ old('tahun', $tahunAjaran->tahun) }}" class="form-control @error('tahun') is-invalid @enderror" placeholder="Contoh: 2024/2025" required>
                    @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Semester</label>
                    <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                        <option value="Ganjil" {{ old('semester', $tahunAjaran->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ old('semester', $tahunAjaran->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                    @error('semester') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                    <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-secondary ms-2" style="border-radius: 10px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

