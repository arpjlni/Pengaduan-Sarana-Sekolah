@extends('layouts.app')

@section('title', 'Kelola Kategori')
@section('role-label', 'Panel Admin')
@section('page-title', 'Kelola Kategori')
@section('user-info', session('admin_username'))

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('admin.aspirasi.index') }}" class="nav-link">
        <i class="bi bi-inbox"></i> Daftar Aspirasi
    </a>
    <a href="{{ route('admin.kategori.index') }}" class="nav-link active">
        <i class="bi bi-tags"></i> Kelola Kategori
    </a>
    <a href="{{ route('admin.siswa.index') }}" class="nav-link">
        <i class="bi bi-people"></i> Kelola Siswa
    </a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-plus-circle me-2"></i>Tambah Kategori</div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="ket_kategori" class="form-control"
                               placeholder="Contoh: Kebersihan" maxlength="30" required>
                    </div>
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-plus me-1"></i>Tambah
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-list-ul me-2"></i>Daftar Kategori</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>#</th><th>Nama Kategori</th><th>Jumlah Aspirasi</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $i => $k)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $k->ket_kategori }}</td>
                            <td><span class="badge bg-secondary">{{ $k->aspirasis_count }}</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning"
                                    onclick="editKategori({{ $k->id_kategori }}, '{{ $k->ket_kategori }}')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.kategori.destroy', $k->id_kategori) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Edit Kategori</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <input type="text" name="ket_kategori" id="editInput" class="form-control" maxlength="30" required>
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
function editKategori(id, nama) {
    document.getElementById('editInput').value = nama;
    document.getElementById('editForm').action = '/admin/kategori/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush
