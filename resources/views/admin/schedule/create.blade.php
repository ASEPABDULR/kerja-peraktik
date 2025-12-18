@extends('layouts.main')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Tambah Jadwal Mengajar</h2>
            <p class="text-muted mb-0">Atur jadwal mengajar untuk guru</p>
        </div>
        <a href="{{ route('schedule.index') }}" class="btn btn-outline-secondary" style="border-radius: 10px;">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('schedule.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label class="form-label">Guru <span class="text-danger">*</span></label>
                    <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option value="" disabled selected>Pilih Guru</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->kodeguru }}" {{ old('user_id') == $guru->kodeguru ? 'selected' : '' }}>
                                {{ $guru->nama }} ({{ $guru->kodeguru }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                    <select name="mapel_id" class="form-select @error('mapel_id') is-invalid @enderror" required>
                        <option value="" disabled selected>Pilih Mapel</option>
                        @foreach($mapels as $mapel)
                            <option value="{{ $mapel->kodemapel }}" {{ old('mapel_id') == $mapel->kodemapel ? 'selected' : '' }}>
                                {{ $mapel->namamapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('mapel_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelas <span class="text-danger">*</span></label>
                    <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                        <option value="" disabled selected>Pilih Kelas</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id_kelas }}" {{ old('kelas_id') == $item->id_kelas ? 'selected' : '' }}>
                                {{ $item->kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Hari <span class="text-danger">*</span></label>
                    <select name="hari" class="form-select @error('hari') is-invalid @enderror" required>
                        <option value="" disabled selected>Pilih Hari</option>
                        <option value="Senin" {{ old('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                        <option value="Selasa" {{ old('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="Rabu" {{ old('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="Kamis" {{ old('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="Jumat" {{ old('hari') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                        <option value="Sabtu" {{ old('hari') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                    </select>
                    @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" class="form-control @error('jam_mulai') is-invalid @enderror" required>
                    @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" class="form-control @error('jam_selesai') is-invalid @enderror" required>
                    @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <div class="alert alert-info" style="border-radius: 10px;">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Tahun Ajaran:</strong> {{ $activeYear->tahun }} - {{ $activeYear->semester }}
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                    <a href="{{ route('schedule.index') }}" class="btn btn-secondary ms-2" style="border-radius: 10px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
