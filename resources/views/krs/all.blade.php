@extends('layouts.app')

@section('header', 'Semua KRS Mahasiswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <form method="GET" class="d-flex gap-2 align-items-center" style="max-width: 350px; width: 100%;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari nama / NPM..." value="{{ $search }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle table-hover">
                <thead>
                    <tr>
                        <th style="width: 150px;">NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th style="width: 150px;">Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($krs as $item)
                        <tr>
                            <td><span class="badge bg-secondary font-monospace" style="font-size: 0.85rem;">{{ $item->npm }}</span></td>
                            <td class="fw-semibold text-dark">{{ $item->mahasiswa->nama ?? '-' }}</td>
                            <td><span class="badge bg-light text-secondary border font-monospace">{{ $item->kode_matakuliah }}</span></td>
                            <td class="text-dark">{{ $item->mataKuliah->nama_matakuliah ?? '-' }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $item->mataKuliah->sks ?? '-' }} SKS</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-card-checklist fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                Belum ada entri KRS mahasiswa yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">{{ $krs->links() }}</div>
@endsection
