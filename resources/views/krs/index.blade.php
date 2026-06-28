@extends('layouts.app')

@section('header', 'KRS Saya')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-card-checklist text-primary fs-5"></i>
                    <span>Mata Kuliah yang Diambil</span>
                </span>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-primary text-white font-monospace" style="font-size: 0.85rem; padding: 0.5rem 0.8rem;">Total SKS: {{ $totalSks }}</span>
                    <a href="{{ route('krs.export-pdf') }}" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                        <i class="bi bi-file-earmark-pdf"></i> <span>Export PDF</span>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle table-hover">
                        <thead>
                            <tr>
                                <th style="width: 150px;">Kode</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th class="text-end" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($krs as $item)
                                <tr>
                                    <td><span class="badge bg-secondary">{{ $item->kode_matakuliah }}</span></td>
                                    <td class="fw-semibold text-dark">{{ $item->mataKuliah->nama_matakuliah ?? '-' }}</td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $item->mataKuliah->sks ?? '-' }} SKS</span></td>
                                    <td class="text-end">
                                        <form action="{{ route('krs.destroy', $item) }}" method="POST" onsubmit="return confirm('Drop mata kuliah ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" type="submit">
                                                <i class="bi bi-x-circle"></i> <span>Drop</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">
                                        <i class="bi bi-journal-x fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                        Belum ada mata kuliah yang diambil.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle text-primary fs-5"></i>
                <span>Ambil Mata Kuliah</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('krs.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Pilih Mata Kuliah Tersedia</label>
                        <select name="kode_matakuliah" class="form-select" required>
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach ($mataKuliahTersedia as $mk)
                                <option value="{{ $mk->kode_matakuliah }}">{{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)</option>
                            @endforeach
                        </select>
                        @if ($mataKuliahTersedia->isEmpty())
                            <div class="mt-2 text-info small d-flex align-items-center gap-1">
                                <i class="bi bi-info-circle-fill"></i>
                                <span>Semua mata kuliah yang tersedia sudah diambil.</span>
                            </div>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2" {{ $mataKuliahTersedia->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-plus-lg"></i> <span>Tambah ke KRS</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
