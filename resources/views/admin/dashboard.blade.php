@extends('layouts.main')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Dashboard Administrator</h2>
            <p class="text-muted mb-0">Selamat datang, {{ session('guru_nama') }}</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Guru Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; border-left: 4px solid #667eea !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2" style="font-size: 0.875rem; font-weight: 500;">Total Guru</p>
                            <h3 class="mb-0" style="color: #667eea; font-weight: 700;">{{ $totalGuru }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-chalkboard-teacher fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Agenda Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; border-left: 4px solid #48bb78 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2" style="font-size: 0.875rem; font-weight: 500;">Total Agenda</p>
                            <h3 class="mb-0" style="color: #48bb78; font-weight: 700;">{{ $totalAgenda }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-calendar-alt fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Mapel Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; border-left: 4px solid #ed8936 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2" style="font-size: 0.875rem; font-weight: 500;">Total Mapel</p>
                            <h3 class="mb-0" style="color: #ed8936; font-weight: 700;">{{ $totalMapel }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-book fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Kelas Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; border-left: 4px solid #4299e1 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2" style="font-size: 0.875rem; font-weight: 500;">Total Kelas</p>
                            <h3 class="mb-0" style="color: #4299e1; font-weight: 700;">{{ $totalKelas }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-door-open fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Jurnal Terbaru -->
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 py-3" style="border-radius: 15px 15px 0 0;">
            <h5 class="mb-0" style="color: #2d3748; font-weight: 600;">
                <i class="fas fa-clock me-2 text-primary"></i>Aktivitas Jurnal Terbaru
            </h5>
        </div>
        <div class="card-body p-0">
            @if($agendaTerbaru->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th style="padding: 15px; font-weight: 600; color: #2d3748;">Tanggal</th>
                                <th style="padding: 15px; font-weight: 600; color: #2d3748;">Guru</th>
                                <th style="padding: 15px; font-weight: 600; color: #2d3748;">Mapel</th>
                                <th style="padding: 15px; font-weight: 600; color: #2d3748;">Kelas</th>
                                <th style="padding: 15px; font-weight: 600; color: #2d3748;">Materi</th>
                                <th style="padding: 15px; font-weight: 600; color: #2d3748;">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($agendaTerbaru as $agenda)
                                <tr>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        <span class="badge bg-light text-dark">
                                            {{ \Carbon\Carbon::parse($agenda->tanggal)->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        {{ $agenda->schedule->guru->nama ?? ($agenda->schedule ? 'N/A' : 'Data Lama') }}
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        {{ $agenda->schedule->mapel->namamapel ?? ($agenda->schedule ? '-' : 'Data Lama') }}
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        @if($agenda->schedule)
                                            <span class="badge bg-info">{{ $agenda->schedule->kelas->kelas ?? '-' }}</span>
                                        @else
                                            <span class="badge bg-secondary">Data Lama</span>
                                        @endif
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        <span style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            {{ $agenda->materi }}
                                        </span>
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        @if($agenda->schedule)
                                            {{ \Carbon\Carbon::parse($agenda->schedule->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($agenda->schedule->jam_selesai)->format('H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada aktivitas jurnal</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
