@extends('layouts.app')

@section('title', 'Kelola Siswa')
@section('role-label', 'Panel Admin')
@section('page-title', 'Kelola Data Siswa')
@section('user-info', session('admin_username'))

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('admin.aspirasi.index') }}" class="nav-link">
        <i class="bi bi-inbox"></i> Daftar Aspirasi
    </a>
    <a href="{{ route('admin.kategori.index') }}" class="nav-link">
        <i class="bi bi-tags"></i> Kelola Kategori
    </a>
    <a href="{{ route('admin.siswa.index') }}" class="nav-link active">
        <i class="bi bi-people"></i> Kelola Siswa
    </a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-person-plus me-2"></i>Tambah Siswa</div>
            <div class="card-body">
                <form action="{{ route('admin.siswa.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIS</label>
                        <input type="number" name="nis" class="form-control" placeholder="Nomor Induk Siswa" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kelas</label>
                        <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" maxlength="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-plus me-1"></i>Tambah Siswa
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-people me-2"></i>Daftar Siswa</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>NIS</th><th>Kelas</th><th>Jumlah Aspirasi</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($siswas as $s)
                            <tr>
                                <td><strong>{{ $s->nis }}</strong></td>
                                <td>{{ $s->kelas }}</td>
                                <td><span class="badge bg-secondary">{{ $s->aspirasis_count }}</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-warning"
                                        onclick="editSiswa({{ $s->nis }}, '{{ $s->kelas }}')">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.siswa.destroy', $s->nis) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus siswa ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Edit Data Siswa</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kelas</label>
                        <input type="text" name="kelas" id="editKelas" class="form-control" maxlength="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editSiswa(nis, kelas) {
    document.getElementById('editKelas').value = kelas;
    document.getElementById('editForm').action = '/admin/siswa/' + nis;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush
