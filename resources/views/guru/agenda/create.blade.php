@extends('layouts.main')

@section('title', 'Tambah Jurnal Mengajar')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Tambah Jurnal Mengajar</h2>
            <p class="text-muted mb-0">Lengkapi data kegiatan mengajar Anda</p>
        </div>
        <a href="{{ route('guru.agenda.index') }}" class="btn btn-outline-secondary" style="border-radius: 10px;">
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

            @if(!$schedule)
                <div class="mb-3">
                    <div class="alert alert-info" style="border-radius: 12px;">
                        <i class="fas fa-info-circle me-2"></i>Pilih jadwal hari ini untuk mengisi jurnal.
                    </div>
                </div>
                @if($activeYear && $schedulesToday->count() > 0)
                    <div class="row g-3">
                        @foreach($schedulesToday as $item)
                            @php
                                $agendaToday = $agendasToday->get($item->id);
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border {{ $agendaToday ? 'border-success' : 'border-primary' }}" style="border-radius: 12px;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">{{ $item->mapel->namamapel ?? '-' }}</h6>
                                            @if($agendaToday)
                                                <span class="badge bg-success">Sudah Diisi</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Belum Diisi</span>
                                            @endif
                                        </div>
                                        <p class="text-muted mb-2 small">
                                            <i class="fas fa-users me-1"></i>{{ $item->kelas->kelas ?? '-' }}
                                        </p>
                                        <p class="text-muted mb-3 small">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                        </p>
                                        @if($agendaToday)
                                            <button class="btn btn-sm btn-outline-secondary w-100" style="border-radius: 8px;" disabled>
                                                <i class="fas fa-check me-1"></i>Jurnal sudah diisi
                                            </button>
                                        @else
                                            <a href="{{ route('guru.agenda.create', ['schedule_id' => $item->id]) }}" class="btn btn-sm btn-primary w-100" style="border-radius: 8px;">
                                                <i class="fas fa-plus-circle me-1"></i>Isi Jurnal
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                        <p>Tidak ada jadwal mengajar hari ini.</p>
                    </div>
                @endif
            @else
                <!-- Info Jadwal (Read-Only) -->
                <div class="card bg-light mb-4" style="border-radius: 12px;">
                    <div class="card-body">
                        <h6 class="card-title mb-3"><i class="fas fa-info-circle me-2"></i>Informasi Jadwal</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label text-muted small">Mata Pelajaran</label>
                                <div class="fw-semibold">{{ $schedule->mapel->namamapel ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small">Kelas</label>
                                <div class="fw-semibold">{{ $schedule->kelas->kelas ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small">Jam</label>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($schedule->jam_mulai)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($schedule->jam_selesai)->format('H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('guru.agenda.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                    <div class="col-md-6">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::today()->format('Y-m-d')) }}" class="form-control @error('tanggal') is-invalid @enderror" required>
                        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Materi Pembelajaran <span class="text-danger">*</span></label>
                        <textarea name="materi" rows="3" class="form-control @error('materi') is-invalid @enderror" placeholder="Materi yang diajarkan" required>{{ old('materi') }}</textarea>
                        @error('materi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Foto Kegiatan <span class="text-danger">*</span></label>
                        <input type="file" name="foto_kegiatan" class="form-control @error('foto_kegiatan') is-invalid @enderror" accept=".jpg,.jpeg,.png" required>
                        @error('foto_kegiatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Maks 2MB, format jpg/png</small>
                    </div>

                    <!-- Panel Absensi -->
                    <div class="col-12">
                        <hr>
                        <h6 class="mb-3"><i class="fas fa-clipboard-list me-2"></i>Absensi Siswa</h6>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jumlah Hadir <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_hadir" value="{{ old('jumlah_hadir', 0) }}" class="form-control @error('jumlah_hadir') is-invalid @enderror" min="0" required>
                        @error('jumlah_hadir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jumlah Sakit <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_sakit" value="{{ old('jumlah_sakit', 0) }}" class="form-control @error('jumlah_sakit') is-invalid @enderror" min="0" required>
                        @error('jumlah_sakit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jumlah Izin <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_izin" value="{{ old('jumlah_izin', 0) }}" class="form-control @error('jumlah_izin') is-invalid @enderror" min="0" required>
                        @error('jumlah_izin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jumlah Alpha <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_alpha" value="{{ old('jumlah_alpha', 0) }}" class="form-control @error('jumlah_alpha') is-invalid @enderror" min="0" required>
                        @error('jumlah_alpha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Catatan Absensi (Opsional)</label>
                        <textarea name="keterangan_absensi" rows="3" class="form-control @error('keterangan_absensi') is-invalid @enderror" placeholder="Contoh: Zian (Sakit), Budi (Izin), atau catatan khusus lainnya">{{ old('keterangan_absensi') }}</textarea>
                        @error('keterangan_absensi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Catat nama siswa yang tidak hadir atau keterangan khusus</small>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                        <a href="{{ route('guru.agenda.index') }}" class="btn btn-secondary ms-2" style="border-radius: 10px;">Batal</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
