<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function create()
    {
        $kategoris = Kategori::all();
        return view('siswa.aspirasi.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori'  => 'required|exists:kategoris,id_kategori',
            'lokasi'       => 'required|string|max:50',
            'kelas_lokasi' => 'nullable|string|max:50',
            'ket'          => 'required|string|max:255',
        ]);

        Aspirasi::create([
            'nis'          => session('siswa_nis'),
            'id_kategori'  => $request->id_kategori,
            'lokasi'       => $request->lokasi,
            'kelas_lokasi' => $request->kelas_lokasi,
            'ket'          => $request->ket,
            'status'       => Aspirasi::STATUS_MENUNGGU,
        ]);

        return redirect()->route('siswa.aspirasi.history')->with('success', 'Aspirasi berhasil dikirim!');
    }

    public function history()
    {
        $aspirasis = Aspirasi::with('kategori')
            ->where('nis', session('siswa_nis'))
            ->latest()
            ->paginate(10);

        return view('siswa.aspirasi.history', compact('aspirasis'));
    }

    public function show(Aspirasi $aspirasi)
    {
        // Pastikan hanya pemilik yang bisa lihat
        if ($aspirasi->nis != session('siswa_nis')) {
            abort(403);
        }

        $aspirasi->load('kategori');
        return view('siswa.aspirasi.show', compact('aspirasi'));
    }
}
