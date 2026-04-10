@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('role-label', 'Portal Siswa')
@section('page-title', 'Dashboard')
@section('user-info', 'NIS: ' . session('siswa_nis') . ' | ' . session('siswa_kelas'))

@section('sidebar-menu')
    <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('siswa.aspirasi.create') }}" class="nav-link {{ request()->routeIs('siswa.aspirasi.create') ? 'active' : '' }}">
        <i class="bi bi-plus-circle"></i> Kirim Aspirasi
    </a>
    <a href="{{ route('siswa.aspirasi.history') }}" class="nav-link {{ request()->routeIs('siswa.aspirasi.history') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Histori Aspirasi
    </a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-inbox-fill fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Aspirasi</div>
                    <div class="fs-3 fw-bold">{{ $total }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Menunggu</div>
                    <div class="fs-3 fw-bold text-warning">{{ $menunggu }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 p-3">
                    <i class="bi bi-arrow-repeat fs-4 text-info"></i>
                </div>
                <div>
                    <div class="text-muted small">Diproses</div>
                    <div class="fs-3 fw-bold text-info">{{ $proses }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                    <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Selesai</div>
                    <div class="fs-3 fw-bold text-success">{{ $selesai }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-megaphone fs-1 text-primary mb-3 d-block"></i>
        <h5 class="fw-bold">Sampaikan Aspirasi Anda</h5>
        <p class="text-muted">Laporkan masalah sarana dan prasarana sekolah agar segera ditindaklanjuti.</p>
        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-circle me-2"></i>Kirim Aspirasi Baru
        </a>
    </div>
</div>
@endsection
