@extends('layouts.app')

@section('title', 'Kirim Aspirasi')
@section('role-label', 'Portal Siswa')
@section('page-title', 'Input Aspirasi')
@section('user-info', 'NIS: ' . session('siswa_nis') . ' | ' . session('siswa_kelas'))

@section('sidebar-menu')
    <a href="{{ route('siswa.dashboard') }}" class="nav-link">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('siswa.aspirasi.create') }}" class="nav-link active">
        <i class="bi bi-plus-circle"></i> Kirim Aspirasi
    </a>
    <a href="{{ route('siswa.aspirasi.history') }}" class="nav-link">
        <i class="bi bi-clock-history"></i> Histori Aspirasi
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-megaphone me-2"></i>Form Aspirasi Siswa
            </div>
            <div class="card-body">
                <form action="{{ route('siswa.aspirasi.store') }}" method="POST">
                    @csrf

                    {{-- Info Pelapor (readonly) --}}
                    <div class="mb-3 p-3 bg-light rounded border">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="text-muted small">NIS Pelapor</div>
                                <div class="fw-semibold">{{ session('siswa_nis') }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small">Kelas Pelapor</div>
                                <div class="fw-semibold">{{ session('siswa_kelas') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lokasi</label>
                        <select name="lokasi" id="lokasiSelect" class="form-select" required
                                onchange="toggleKelasLokasi(this.value)">
                            <option value="">-- Pilih Lokasi --</option>
                            @php
                                $lokasiList = ['Ruang Kelas', 'Laboratorium', 'Perpustakaan', 'Kantin', 'Toilet', 'Lapangan', 'Koridor', 'Parkiran', 'Lainnya'];
                            @endphp
                            @foreach($lokasiList as $l)
                                <option value="{{ $l }}" {{ old('lokasi') === $l ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                        @error('lokasi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    {{-- Field kelas/ruangan spesifik --}}
                    <div class="mb-3" id="kelasLokasiWrapper" style="display:none">
                        <label class="form-label fw-semibold" id="kelasLokasiLabel">
                            Kelas / Ruangan <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="kelas_lokasi" id="kelasLokasiInput"
                               class="form-control"
                               placeholder="Contoh: XII RPL 1, Lab Komputer 2, ..."
                               value="{{ old('kelas_lokasi') }}" maxlength="50">
                        <div class="form-text text-muted" id="kelasLokasiHint">
                            Sebutkan kelas atau ruangan yang lebih spesifik.
                        </div>
                        @error('kelas_lokasi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id_kategori }}" {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
                                    {{ $k->ket_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="ket" class="form-control" rows="4"
                            placeholder="Jelaskan masalah yang ingin dilaporkan..."
                            maxlength="255" required>{{ old('ket') }}</textarea>
                        @error('ket')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-send me-2"></i>Kirim Aspirasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const lokasiDenganKelas = {
        'Ruang Kelas'  : { label: 'Kelas', hint: 'Contoh: XII RPL 1, XI IPA 2', required: true },
        'Laboratorium' : { label: 'Nama Lab', hint: 'Contoh: Lab Komputer 1, Lab Kimia', required: true },
        'Perpustakaan' : { label: 'Area / Lantai', hint: 'Contoh: Lantai 1, Area Baca', required: false },
        'Toilet'       : { label: 'Lokasi Toilet', hint: 'Contoh: Toilet Lantai 2, Toilet Dekat Kantin', required: true },
        'Koridor'      : { label: 'Koridor / Lantai', hint: 'Contoh: Koridor Lantai 1, Sayap Barat', required: true },
        'Lainnya'      : { label: 'Keterangan Lokasi', hint: 'Sebutkan lokasi lebih spesifik', required: true },
    };

    function toggleKelasLokasi(val) {
        const wrapper = document.getElementById('kelasLokasiWrapper');
        const input   = document.getElementById('kelasLokasiInput');
        const label   = document.getElementById('kelasLokasiLabel');
        const hint    = document.getElementById('kelasLokasiHint');

        if (lokasiDenganKelas[val]) {
            const cfg = lokasiDenganKelas[val];
            label.innerHTML = cfg.label + (cfg.required ? ' <span class="text-danger">*</span>' : ' <span class="text-muted small">(opsional)</span>');
            hint.textContent = cfg.hint;
            input.placeholder = cfg.hint;
            input.required = cfg.required;
            wrapper.style.display = 'block';
        } else {
            wrapper.style.display = 'none';
            input.required = false;
            input.value = '';
        }
    }

    // Trigger on page load jika ada old value
    const initialLokasi = document.getElementById('lokasiSelect').value;
    if (initialLokasi) toggleKelasLokasi(initialLokasi);
</script>
@endpush
