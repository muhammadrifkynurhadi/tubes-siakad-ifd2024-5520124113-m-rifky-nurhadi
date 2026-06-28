@extends('layouts.app')

@section('header', 'Data Mahasiswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <form method="GET" class="d-flex gap-2 align-items-center" style="max-width: 350px; width: 100%;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari nama / NPM..." value="{{ $search }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-lg"></i> <span>Tambah Mahasiswa</span>
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle table-hover">
                <thead>
                    <tr>
                        <th style="width: 200px;">NPM</th>
                        <th>Nama Lengkap</th>
                        <th>Dosen Wali</th>
                        <th class="text-end" style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $item)
                        <tr>
                            <td><span class="badge bg-secondary font-monospace" style="font-size: 0.85rem;">{{ $item->npm }}</span></td>
                            <td class="fw-semibold text-dark">{{ $item->nama }}</td>
                            <td class="text-muted"><i class="bi bi-person-workspace me-1 small"></i> {{ $item->dosenWali->nama ?? '-' }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('mahasiswa.edit', $item) }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-pencil-square"></i> <span>Edit</span>
                                    </a>
                                    <form action="{{ route('mahasiswa.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data mahasiswa ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" type="submit">
                                            <i class="bi bi-trash"></i> <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="bi bi-people fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                Belum ada data mahasiswa yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">{{ $mahasiswa->links() }}</div>
@endsection
