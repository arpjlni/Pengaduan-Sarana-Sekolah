@extends('layouts.app')

@section('title', 'Detail Aspirasi')
@section('role-label', 'Portal Siswa')
@section('page-title', 'Detail Aspirasi')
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
<div class="mb-3">
    <a href="{{ route('siswa.aspirasi.history') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header py-3">
                <i class="bi bi-file-text me-2"></i>Detail Aspirasi #{{ $aspirasi->id_pelaporan }}
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" width="140">Lokasi</td>
                        <td>
                            {{ $aspirasi->lokasi }}
                            @if($aspirasi->kelas_lokasi)
                                <span class="badge bg-light text-dark border ms-1">{{ $aspirasi->kelas_lokasi }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kategori</td>
                        <td>{{ $aspirasi->kategori->ket_kategori ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td>{{ $aspirasi->ket }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td>{{ $aspirasi->created_at->format('d F Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            @php $badge = ['Menunggu'=>'warning','Proses'=>'info','Selesai'=>'success'][$aspirasi->status] ?? 'secondary'; @endphp
                            <span class="badge bg-{{ $badge }} fs-6">{{ $aspirasi->status }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Progress --}}
        <div class="card mb-3">
            <div class="card-header py-3"><i class="bi bi-bar-chart-steps me-2"></i>Progres Perbaikan</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    @foreach(['Menunggu','Proses','Selesai'] as $step)
                    <div class="text-center flex-fill">
                        @php
                            $steps = ['Menunggu'=>1,'Proses'=>2,'Selesai'=>3];
                            $current = $steps[$aspirasi->status] ?? 1;
                            $thisStep = $steps[$step];
                            $cls = $thisStep < $current ? 'bg-success' : ($thisStep === $current ? 'bg-primary' : 'bg-secondary');
                        @endphp
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold {{ $cls }}"
                             style="width:36px;height:36px">{{ $thisStep }}</div>
                        <div class="small mt-1 {{ $thisStep === $current ? 'fw-bold text-primary' : 'text-muted' }}">{{ $step }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Feedback --}}
        @if($aspirasi->feedback)
        <div class="card border-success">
            <div class="card-header py-3 bg-success bg-opacity-10 text-success">
                <i class="bi bi-chat-dots me-2"></i>Umpan Balik dari Admin
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $aspirasi->feedback }}</p>
            </div>
        </div>
        @else
        <div class="card border-secondary">
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-chat-dots fs-3 d-block mb-2"></i>
                Belum ada umpan balik dari admin.
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
