@extends('layouts.main')

@section('title', 'Data Mapel')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Data Mapel</h2>
            <p class="text-muted mb-0">Kelola daftar mata pelajaran</p>
        </div>
        <a href="{{ route('mapel.create') }}" class="btn btn-primary" style="border-radius: 10px;">
            <i class="fas fa-plus-circle me-2"></i>Tambah Mapel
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
                            <th style="padding: 14px;">Kode Mapel</th>
                            <th style="padding: 14px;">Nama Mapel</th>
                            <th style="padding: 14px; width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mapels as $mapel)
                            <tr>
                                <td style="padding: 14px;">{{ $mapel->kodemapel }}</td>
                                <td style="padding: 14px;">{{ $mapel->namamapel }}</td>
                                <td style="padding: 14px;">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('mapel.edit', $mapel->kodemapel) }}" class="btn btn-sm btn-warning text-white" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('mapel.destroy', $mapel->kodemapel) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mapel ini?');">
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
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data mapel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0" style="border-radius: 0 0 15px 15px;">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Menampilkan {{ $mapels->count() }} dari {{ $mapels->total() }} data</p>
                {{ $mapels->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

