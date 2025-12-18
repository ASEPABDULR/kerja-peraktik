@extends('layouts.main')

@section('title', 'Tahun Ajaran')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Tahun Ajaran</h2>
            <p class="text-muted mb-0">Kelola tahun ajaran dan semester</p>
        </div>
        <a href="{{ route('tahun-ajaran.create') }}" class="btn btn-primary" style="border-radius: 10px;">
            <i class="fas fa-plus-circle me-2"></i>Tambah Tahun Ajaran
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
                            <th style="padding: 14px;">#</th>
                            <th style="padding: 14px;">Tahun</th>
                            <th style="padding: 14px;">Semester</th>
                            <th style="padding: 14px;">Status</th>
                            <th style="padding: 14px; width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tahunAjarans as $row)
                            <tr>
                                <td style="padding: 14px;">{{ $loop->iteration + ($tahunAjarans->currentPage() - 1) * $tahunAjarans->perPage() }}</td>
                                <td style="padding: 14px;">{{ $row->tahun }}</td>
                                <td style="padding: 14px;">{{ $row->semester }}</td>
                                <td style="padding: 14px;">
                                    @if($row->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Non-aktif</span>
                                    @endif
                                </td>
                                <td style="padding: 14px;">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('tahun-ajaran.edit', $row->id) }}" class="btn btn-sm btn-warning text-white" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tahun-ajaran.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 8px;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @if(!$row->is_active)
                                            <a href="{{ route('tahun-ajaran.activate', $row->id) }}" class="btn btn-sm btn-success" style="border-radius: 8px;">
                                                <i class="fas fa-toggle-on"></i> Aktifkan
                                            </a>
                                        @else
                                            <button class="btn btn-sm btn-success" style="border-radius: 8px;" disabled>
                                                <i class="fas fa-check"></i> Aktif
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data tahun ajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0" style="border-radius: 0 0 15px 15px;">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Menampilkan {{ $tahunAjarans->count() }} dari {{ $tahunAjarans->total() }} data</p>
                {{ $tahunAjarans->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

