@extends('layouts.app')

@section('title', 'Histori Aspirasi')
@section('role-label', 'Portal Siswa')
@section('page-title', 'Daftar Aspirasi Saya')
@section('user-info', 'NIS: ' . session('siswa_nis') . ' | ' . session('siswa_kelas'))

@section('sidebar-menu')
    <a href="{{ route('siswa.dashboard') }}" class="nav-link">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('siswa.aspirasi.create') }}" class="nav-link">
        <i class="bi bi-plus-circle"></i> Kirim Aspirasi
    </a>
    <a href="{{ route('siswa.aspirasi.history') }}" class="nav-link active">
        <i class="bi bi-clock-history"></i> Histori Aspirasi
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Histori Aspirasi Saya</span>
        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus me-1"></i>Kirim Baru
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Progres</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasis as $i => $a)
                    <tr>
                        <td>{{ $aspirasis->firstItem() + $i }}</td>
                        <td>{{ $a->lokasi }}@if($a->kelas_lokasi) <small class="text-muted d-block">{{ $a->kelas_lokasi }}</small>@endif</td>
                        <td>{{ $a->kategori->ket_kategori ?? '-' }}</td>
                        <td>{{ Str::limit($a->ket, 40) }}</td>
                        <td>
                            @php $badge = ['Menunggu'=>'warning','Proses'=>'info','Selesai'=>'success'][$a->status] ?? 'secondary'; @endphp
                            <span class="badge bg-{{ $badge }}">{{ $a->status }}</span>
                        </td>
                        <td>
                            @if($a->status === 'Menunggu')
                                <div class="progress" style="height:8px;width:80px">
                                    <div class="progress-bar bg-warning" style="width:10%"></div>
                                </div>
                            @elseif($a->status === 'Proses')
                                <div class="progress" style="height:8px;width:80px">
                                    <div class="progress-bar bg-info" style="width:55%"></div>
                                </div>
                            @else
                                <div class="progress" style="height:8px;width:80px">
                                    <div class="progress-bar bg-success" style="width:100%"></div>
                                </div>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $a->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('siswa.aspirasi.show', $a->id_pelaporan) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada aspirasi. <a href="{{ route('siswa.aspirasi.create') }}">Kirim sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($aspirasis->hasPages())
    <div class="card-footer">{{ $aspirasis->links() }}</div>
    @endif
</div>
@endsection
