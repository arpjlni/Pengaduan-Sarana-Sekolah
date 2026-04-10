@extends('layouts.app')

@section('title', 'Detail Aspirasi')
@section('role-label', 'Panel Admin')
@section('page-title', 'Detail Aspirasi #' . $aspirasi->id_pelaporan)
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
<div class="mb-3">
    <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-file-text me-2"></i>Informasi Aspirasi
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" width="160">ID Pelaporan</td>
                        <td><strong>#{{ $aspirasi->id_pelaporan }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">NIS Pelapor</td>
                        <td>{{ $aspirasi->nis }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kelas</td>
                        <td>{{ $aspirasi->siswa->kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kategori</td>
                        <td>{{ $aspirasi->kategori->ket_kategori ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lokasi</td>
                        <td>
                            {{ $aspirasi->lokasi }}
                            @if($aspirasi->kelas_lokasi)
                                <span class="badge bg-light text-dark border ms-1">{{ $aspirasi->kelas_lokasi }}</span>
                            @endif
                        </td>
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
                    @if($aspirasi->feedback)
                    <tr>
                        <td class="text-muted">Feedback</td>
                        <td>{{ $aspirasi->feedback }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        {{-- Update Status --}}
        <div class="card mb-3">
            <div class="card-header py-3">
                <i class="bi bi-arrow-repeat me-2"></i>Update Status
            </div>
            <div class="card-body">
                <form action="{{ route('admin.aspirasi.status', $aspirasi->id_pelaporan) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Penyelesaian</label>
                        <select name="status" class="form-select">
                            @foreach($statusList as $s)
                                <option value="{{ $s }}" {{ $aspirasi->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-check2 me-1"></i>Simpan Status
                    </button>
                </form>
            </div>
        </div>

        {{-- Beri Feedback --}}
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-chat-dots me-2"></i>Beri Feedback
            </div>
            <div class="card-body">
                <form action="{{ route('admin.aspirasi.feedback', $aspirasi->id_pelaporan) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pesan Feedback</label>
                        <textarea name="feedback" class="form-control" rows="4"
                            placeholder="Tulis feedback untuk siswa...">{{ $aspirasi->feedback }}</textarea>
                    </div>
                    <button class="btn btn-success w-100">
                        <i class="bi bi-send me-1"></i>Kirim Feedback
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
