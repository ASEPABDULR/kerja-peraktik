@extends('layouts.main')

@section('title', 'Data Kelas')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Data Kelas</h2>
            <p class="text-muted mb-0">Kelola daftar kelas</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('kelas.create') }}" class="btn btn-primary" style="border-radius: 10px;">
                <i class="fas fa-plus-circle me-2"></i>Tambah Kelas
            </a>
        </div>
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
                            <th style="padding: 14px;">ID</th>
                            <th style="padding: 14px;">Nama Kelas</th>
                            <th style="padding: 14px; width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kelas as $item)
                            <tr>
                                <td style="padding: 14px;">{{ $item->id_kelas }}</td>
                                <td style="padding: 14px;">{{ $item->kelas }}</td>
                                <td style="padding: 14px;">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('kelas.edit', $item->id_kelas) }}" class="btn btn-sm btn-warning text-white" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('kelas.destroy', $item->id_kelas) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini?');">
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
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data kelas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0" style="border-radius: 0 0 15px 15px;">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Menampilkan {{ $kelas->count() }} dari {{ $kelas->total() }} data</p>
                {{ $kelas->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@endsection
