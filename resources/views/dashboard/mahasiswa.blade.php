@extends('layouts.app')

@section('header', 'Dashboard Mahasiswa')

@section('content')
@if (!$mahasiswa)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> Akun anda belum terhubung dengan data mahasiswa. Hubungi admin untuk menautkan NPM anda.
    </div>
@else
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card card-stat shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-fingerprint fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">NPM</div>
                        <div class="fs-5 fw-bold">{{ $mahasiswa->npm }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-person-workspace fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Dosen Wali</div>
                        <div class="fs-5 fw-bold text-truncate" style="max-width: 180px;">{{ $mahasiswa->dosenWali->nama ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-award fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total SKS Diambil</div>
                        <div class="fs-5 fw-bold">{{ $totalSks }} SKS</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-journal-check text-primary fs-5"></i>
            <span>Mata Kuliah yang Sedang Diambil</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Mata Kuliah</th>
                            <th>SKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($krs as $item)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $item->kode_matakuliah }}</span></td>
                                <td class="fw-semibold text-dark">{{ $item->mataKuliah->nama_matakuliah ?? '-' }}</td>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $item->mataKuliah->sks ?? '-' }} SKS</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-5">
                                    <i class="bi bi-journal-x fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                    Belum ada mata kuliah yang diambil. Silakan ke menu <a href="{{ route('krs.index') }}" class="text-primary fw-semibold text-decoration-none">KRS Saya</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
