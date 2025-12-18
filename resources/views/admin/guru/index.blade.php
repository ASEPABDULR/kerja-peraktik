@extends('layouts.main')

@section('title', 'Data Guru')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="color: #2d3748; font-weight: 700;">Data Guru</h2>
            <p class="text-muted mb-0">Kelola data guru dan akun pengguna</p>
        </div>
        <a href="{{ route('guru.create') }}" class="btn btn-primary" style="border-radius: 10px;">
            <i class="fas fa-plus-circle me-2"></i>Tambah Guru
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
                            <th style="padding: 14px;">Kode Guru</th>
                            <th style="padding: 14px;">Nama</th>
                            <th style="padding: 14px;">Email</th>
                            <th style="padding: 14px;">No. HP</th>
                            <th style="padding: 14px;">Role</th>
                            <th style="padding: 14px; width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gurus as $guru)
                            <tr>
                                <td style="padding: 14px;">{{ $guru->kodeguru }}</td>
                                <td style="padding: 14px;">{{ $guru->nama }}</td>
                                <td style="padding: 14px;">{{ $guru->email }}</td>
                                <td style="padding: 14px;">{{ $guru->nohp }}</td>
                                <td style="padding: 14px;">
                                    <span class="badge {{ $guru->user_role_id == 1 ? 'bg-primary' : 'bg-success' }}">
                                        {{ $guru->user_role_id == 1 ? 'Administrator' : 'Guru' }}
                                    </span>
                                </td>
                                <td style="padding: 14px;">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('guru.edit', $guru->kodeguru) }}" class="btn btn-sm btn-warning text-white" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('guru.destroy', $guru->kodeguru) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus guru ini?');">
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
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data guru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0" style="border-radius: 0 0 15px 15px;">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Menampilkan {{ $gurus->count() }} dari {{ $gurus->total() }} data</p>
                {{ $gurus->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

