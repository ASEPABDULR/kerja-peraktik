@extends('layouts.main')

@section('title', 'Data Agenda')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Data Agenda</h2>
            <p class="text-muted mb-0">Semua agenda dari guru</p>
        </div>
        <a href="{{ route('admin.agenda.export-pdf') }}" class="btn btn-success" style="border-radius: 10px;">
            <i class="fas fa-file-pdf me-2"></i>Export Rekap PDF
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            {{ session('success') }}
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
                            <th style="padding: 14px;">Tanggal & Jam</th>
                            <th style="padding: 14px;">Nama Guru</th>
                            <th style="padding: 14px;">Mapel & Kelas</th>
                            <th style="padding: 14px;">Materi</th>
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
                                    <div class="text-muted" style="font-size: 0.9rem;">
                                        @if($agenda->schedule)
                                            {{ \Carbon\Carbon::parse($agenda->schedule->jam_mulai)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($agenda->schedule->jam_selesai)->format('H:i') }}
                                        @else
                                            <span class="text-danger">Data Lama</span>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 14px;">{{ $agenda->schedule ? ($agenda->schedule->guru->nama ?? '-') : 'Data Lama' }}</td>
                                <td style="padding: 14px;">
                                    <div class="fw-semibold">{{ $agenda->schedule ? ($agenda->schedule->mapel->namamapel ?? '-') : 'Data Lama' }}</div>
                                    <div class="text-muted" style="font-size: 0.9rem;">{{ $agenda->schedule ? ($agenda->schedule->kelas->kelas ?? '-') : 'Data Lama' }}</div>
                                </td>
                                <td style="padding: 14px; max-width: 280px;">
                                    <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $agenda->materi }}
                                    </div>
                                </td>
                                <td style="padding: 14px;">
                                    @php
                                        $photoPath = !empty($agenda->foto_kegiatan) && file_exists(public_path($agenda->foto_kegiatan))
                                            ? $agenda->foto_kegiatan
                                            : (!empty($agenda->photo) && file_exists(public_path($agenda->photo))
                                                ? $agenda->photo
                                                : null);
                                    @endphp
                                    @if($photoPath)
                                        <img src="{{ asset($photoPath) }}" alt="Foto" style="width: 100px; border-radius: 8px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="padding: 14px;">
                                    <form action="{{ route('admin.agenda.destroy', $agenda->kodeagenda) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus agenda ini?');">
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
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data agenda.</td>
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

