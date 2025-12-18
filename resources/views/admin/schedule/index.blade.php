@extends('layouts.main')

@section('title', 'Kelola Jadwal')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Kelola Jadwal Mengajar</h2>
            <p class="text-muted mb-0">Atur jadwal mengajar untuk guru</p>
            @if($activeYear)
                <small class="text-success"><i class="fas fa-check-circle me-1"></i>Tahun Ajaran: {{ $activeYear->tahun }} - {{ $activeYear->semester }}</small>
            @else
                <small class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>Tidak ada tahun ajaran aktif</small>
            @endif
        </div>
        <a href="{{ route('schedule.create') }}" class="btn btn-primary" style="border-radius: 10px;">
            <i class="fas fa-plus-circle me-2"></i>Tambah Jadwal
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="padding: 14px;">No</th>
                            <th style="padding: 14px;">Guru</th>
                            <th style="padding: 14px;">Mapel</th>
                            <th style="padding: 14px;">Kelas</th>
                            <th style="padding: 14px;">Hari</th>
                            <th style="padding: 14px;">Jam</th>
                            <th style="padding: 14px; width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedules as $schedule)
                            <tr>
                                <td style="padding: 14px;">{{ $loop->iteration + ($schedules->currentPage() - 1) * $schedules->perPage() }}</td>
                                <td style="padding: 14px;">
                                    <div class="fw-semibold">{{ $schedule->guru->nama ?? '-' }}</div>
                                    <small class="text-muted">{{ $schedule->user_id }}</small>
                                </td>
                                <td style="padding: 14px;">{{ $schedule->mapel->namamapel ?? '-' }}</td>
                                <td style="padding: 14px;">{{ $schedule->kelas->kelas ?? '-' }}</td>
                                <td style="padding: 14px;">
                                    <span class="badge bg-info">{{ $schedule->hari }}</span>
                                </td>
                                <td style="padding: 14px;">
                                    <div class="fw-semibold">{{ \Carbon\Carbon::parse($schedule->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->jam_selesai)->format('H:i') }}</div>
                                </td>
                                <td style="padding: 14px;">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('schedule.edit', $schedule->id) }}" class="btn btn-sm btn-warning text-white" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('schedule.destroy', $schedule->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 8px;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada jadwal mengajar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0" style="border-radius: 0 0 15px 15px;">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Menampilkan {{ $schedules->count() }} dari {{ $schedules->total() }} data</p>
                {{ $schedules->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
