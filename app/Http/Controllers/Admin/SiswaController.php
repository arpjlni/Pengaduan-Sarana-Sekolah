<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::withCount('aspirasis')->latest()->get();
        return view('admin.siswa.index', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis'      => 'required|integer|unique:siswas,nis',
            'kelas'    => 'required|string|max:10',
            'password' => 'required|string|min:6',
        ]);

        Siswa::create([
            'nis'      => $request->nis,
            'kelas'    => $request->kelas,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'kelas'    => 'required|string|max:10',
            'password' => 'nullable|string|min:6',
        ]);

        $data = ['kelas' => $request->kelas];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $siswa->update($data);
        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return back()->with('success', 'Data siswa berhasil dihapus.');
    }
}
