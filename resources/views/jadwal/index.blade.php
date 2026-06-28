@extends('layouts.app')

@section('header', 'Jadwal Perkuliahan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <form method="GET" class="d-flex gap-2 align-items-center" style="max-width: 350px; width: 100%;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari hari / mata kuliah / dosen..." value="{{ $search }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('jadwal.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-plus-lg"></i> <span>Tambah Jadwal</span>
        </a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle table-hover">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Dosen Pengajar</th>
                        @if (auth()->user()->isAdmin())
                            <th class="text-end" style="width: 200px;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $item)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $item->hari }}</span></td>
                            <td class="fw-semibold text-primary"><i class="bi bi-clock me-1 small"></i> {{ \Illuminate\Support\Carbon::parse($item->jam)->format('H:i') }}</td>
                            <td class="fw-semibold text-dark">{{ $item->mataKuliah->nama_matakuliah ?? '-' }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary">Kelas {{ $item->kelas }}</span></td>
                            <td class="text-muted"><i class="bi bi-person-workspace me-1 small"></i> {{ $item->dosen->nama ?? '-' }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('jadwal.edit', $item) }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-pencil-square"></i> <span>Edit</span>
                                        </a>
                                        <form action="{{ route('jadwal.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" type="submit">
                                                <i class="bi bi-trash"></i> <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                Belum ada jadwal perkuliahan yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">{{ $jadwal->links() }}</div>
@endsection
