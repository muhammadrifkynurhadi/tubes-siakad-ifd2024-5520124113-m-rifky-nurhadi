@extends('layouts.app')

@section('header', 'Dashboard Admin')

@section('content')
<div class="row g-4">
    <div class="col-md-3 col-6">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-person-badge fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Dosen</div>
                    <div class="fs-3 fw-bold">{{ $totalDosen }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Mahasiswa</div>
                    <div class="fs-3 fw-bold">{{ $totalMahasiswa }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-journal-bookmark fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Mata Kuliah</div>
                    <div class="fs-3 fw-bold">{{ $totalMataKuliah }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-calendar-week fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Jadwal Aktif</div>
                    <div class="fs-3 fw-bold">{{ $totalJadwal }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow-sm">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
            <i class="bi bi-card-checklist fs-3"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-1" style="color: #0f172a;">Total Entri KRS</h6>
            <p class="fs-5 text-muted mb-0"><strong class="text-primary fs-4">{{ $totalKrs }}</strong> entri mata kuliah diambil mahasiswa saat ini</p>
        </div>
    </div>
</div>
@endsection
