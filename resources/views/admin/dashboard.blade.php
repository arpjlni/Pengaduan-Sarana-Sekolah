@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('role-label', 'Panel Admin')
@section('page-title', 'Dashboard')
@section('user-info', session('admin_username'))

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('admin.aspirasi.index') }}" class="nav-link {{ request()->routeIs('admin.aspirasi.*') ? 'active' : '' }}">
        <i class="bi bi-inbox"></i> Daftar Aspirasi
    </a>
    <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
        <i class="bi bi-tags"></i> Kelola Kategori
    </a>
    <a href="{{ route('admin.siswa.index') }}" class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Kelola Siswa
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
    <div class="card-header py-3">
        <i class="bi bi-clock-history me-2"></i>Aspirasi Terbaru
    </div>
    <div class="card-body p-0">
        @php $recents = \App\Models\Aspirasi::with(['siswa','kategori'])->latest()->take(5)->get(); @endphp
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>NIS</th><th>Lokasi</th><th>Kategori</th><th>Keterangan</th><th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recents as $a)
                    <tr>
                        <td>{{ $a->nis }}</td>
                        <td>{{ $a->lokasi }}@if($a->kelas_lokasi) <small class="text-muted d-block">{{ $a->kelas_lokasi }}</small>@endif</td>
                        <td>{{ $a->kategori->ket_kategori ?? '-' }}</td>
                        <td>{{ Str::limit($a->ket, 40) }}</td>
                        <td>
                            @php $badge = ['Menunggu'=>'warning','Proses'=>'info','Selesai'=>'success'][$a->status] ?? 'secondary'; @endphp
                            <span class="badge bg-{{ $badge }}">{{ $a->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.aspirasi.show', $a->id_pelaporan) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada aspirasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
