@extends('layouts.main')

@section('title', 'Agenda Saya')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Agenda Saya</h2>
            <p class="text-muted mb-0">Jadwal mengajar dan riwayat jurnal Anda</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('agenda.export-pdf') }}" class="btn btn-success" style="border-radius: 10px;">
                <i class="fas fa-file-pdf me-2"></i>Export PDF
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Riwayat Jurnal -->
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Jurnal Mengajar</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="padding: 14px;">No</th>
                            <th style="padding: 14px;">Tanggal</th>
                            <th style="padding: 14px;">Mapel & Kelas</th>
                            <th style="padding: 14px;">Jam</th>
                            <th style="padding: 14px;">Materi</th>
                            <th style="padding: 14px;">Absensi</th>
                            <th style="padding: 14px;">Foto</th>
                            <th style="padding: 14px; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($agendas as $agenda)
                            <tr>
                                <td style="padding: 14px;">{{ $loop->iteration + ($agendas->currentPage() - 1) * $agendas->perPage() }}</td>
                                <td style="padding: 14px;">
                                    <div class="fw-semibold">{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d/m/Y') }}</div>
                                </td>
                                <td style="padding: 14px;">
                                    <div class="fw-semibold">{{ $agenda->schedule->mapel->namamapel ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.9rem;">{{ $agenda->schedule->kelas->kelas ?? '-' }}</div>
                                </td>
                                <td style="padding: 14px;">
                                    <div class="text-muted" style="font-size: 0.9rem;">
                                        {{ \Carbon\Carbon::parse($agenda->schedule->jam_mulai)->format('H:i') }} - 
                                        {{ \Carbon\Carbon::parse($agenda->schedule->jam_selesai)->format('H:i') }}
                                    </div>
                                </td>
                                <td style="padding: 14px; max-width: 260px;">
                                    <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $agenda->materi }}
                                    </div>
                                </td>
                                <td style="padding: 14px;">
                                    <div class="small">
                                        <span class="badge bg-success">H: {{ $agenda->jumlah_hadir }}</span>
                                        <span class="badge bg-info">S: {{ $agenda->jumlah_sakit }}</span>
                                        <span class="badge bg-warning text-dark">I: {{ $agenda->jumlah_izin }}</span>
                                        <span class="badge bg-danger">A: {{ $agenda->jumlah_alpha }}</span>
                                    </div>
                                </td>
                                <td style="padding: 14px;">
                                    @if(!empty($agenda->foto_kegiatan))
                                        <img src="{{ asset($agenda->foto_kegiatan) }}" alt="Foto" width="100" class="img-thumbnail" style="object-fit: cover;">
                                    @elseif(!empty($agenda->photo))
                                        <img src="{{ asset($agenda->photo) }}" alt="Foto" width="100" class="img-thumbnail" style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="padding: 14px;">
                                    <form action="{{ route('guru.agenda.destroy', $agenda->kodeagenda) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jurnal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 8px;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada jurnal mengajar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0" style="border-radius: 0 0 15px 15px;">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Menampilkan {{ $agendas->count() }} dari {{ $agendas->total() }} data</p>
                {{ $agendas->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
