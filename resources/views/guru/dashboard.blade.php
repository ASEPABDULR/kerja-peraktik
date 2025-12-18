@extends('layouts.main')

@section('title', 'Dashboard Guru')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Halo, {{ session('guru_nama') }}</h2>
            <p class="text-muted mb-0">Tetap semangat mengajar dan mengisi jurnal hari ini.</p>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-white-50 small">Total Jadwal Hari Ini</div>
                        <h3 class="mb-0">{{ $totalJadwalHariIni }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-white-50 small">Sudah Diisi</div>
                        <h3 class="mb-0">{{ $jurnalSudahDiisi }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-exclamation-circle fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-white-50 small">Belum Diisi</div>
                        <h3 class="mb-0">{{ $jurnalBelumDiisi }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Hari Ini -->
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0" style="color: #2d3748;">Jadwal Mengajar Hari Ini ({{ $hariIni }})</h5>
                <small class="text-muted">Daftar jadwal mengajar dan status pengisian jurnal.</small>
            </div>
            <a href="{{ route('guru.agenda.create') }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Isi Jurnal
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 140px;">Jam</th>
                            <th style="width: 160px;">Kelas</th>
                            <th style="width: 200px;">Mata Pelajaran</th>
                            <th style="width: 140px;">Status</th>
                            <th style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalHariIni as $jadwal)
                            @php
                                $agenda = $jadwal->agenda_hari_ini;
                            @endphp
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                                <td>{{ $jadwal->kelas->kelas ?? '-' }}</td>
                                <td>{{ $jadwal->mapel->namamapel ?? '-' }}</td>
                                <td>
                                    @if($agenda)
                                        <span class="badge bg-success">Sudah Diisi</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Diisi</span>
                                    @endif
                                </td>
                                <td>
                                    @if($agenda)
                                        <button class="btn btn-sm btn-outline-secondary" disabled>
                                            <i class="fas fa-check me-1"></i>Sudah Diisi
                                        </button>
                                    @else
                                        <a href="{{ route('guru.agenda.create', ['schedule_id' => $jadwal->id]) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit me-1"></i>Isi Jurnal
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-calendar-times me-2"></i>Tidak ada jadwal mengajar hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
