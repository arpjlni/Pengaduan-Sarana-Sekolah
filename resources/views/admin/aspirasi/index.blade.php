@extends('layouts.app')

@section('title', 'Daftar Aspirasi')
@section('role-label', 'Panel Admin')
@section('page-title', 'Daftar Aspirasi Masuk')
@section('user-info', session('admin_username'))

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('admin.aspirasi.index') }}" class="nav-link active">
        <i class="bi bi-inbox"></i> Daftar Aspirasi
    </a>
    <a href="{{ route('admin.kategori.index') }}" class="nav-link">
        <i class="bi bi-tags"></i> Kelola Kategori
    </a>
    <a href="{{ route('admin.siswa.index') }}" class="nav-link">
        <i class="bi bi-people"></i> Kelola Siswa
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header py-3">
        <i class="bi bi-funnel me-2"></i>Filter Aspirasi
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.aspirasi.index') }}" class="row g-2">
            <div class="col-md-2">
                <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}" placeholder="Per Tanggal">
            </div>
            <div class="col-md-2">
                <select name="bulan" class="form-select form-select-sm">
                    <option value="">Semua Bulan</option>
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="nis" class="form-control form-control-sm" value="{{ request('nis') }}" placeholder="NIS Siswa">
            </div>
            <div class="col-md-2">
                <select name="id_kategori" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id_kategori }}" {{ request('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
                            {{ $k->ket_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach($statusList as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary btn-sm flex-fill"><i class="bi bi-search"></i> Filter</button>
                <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2"></i>Daftar Aspirasi ({{ $aspirasis->total() }} data)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>NIS Pelapor</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasis as $i => $a)
                    <tr>
                        <td>{{ $aspirasis->firstItem() + $i }}</td>
                        <td><span class="badge bg-secondary">{{ $a->nis }}</span></td>
                        <td>{{ $a->lokasi }}@if($a->kelas_lokasi) <small class="text-muted d-block">{{ $a->kelas_lokasi }}</small>@endif</td>
                        <td>{{ $a->kategori->ket_kategori ?? '-' }}</td>
                        <td>{{ Str::limit($a->ket, 45) }}</td>
                        <td>
                            @php $badge = ['Menunggu'=>'warning','Proses'=>'info','Selesai'=>'success'][$a->status] ?? 'secondary'; @endphp
                            <span class="badge bg-{{ $badge }}">{{ $a->status }}</span>
                        </td>
                        <td class="text-muted small">{{ $a->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.aspirasi.show', $a->id_pelaporan) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Tidak ada data aspirasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($aspirasis->hasPages())
    <div class="card-footer">
        {{ $aspirasis->links() }}
    </div>
    @endif
</div>
@endsection
