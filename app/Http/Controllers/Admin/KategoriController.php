<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('aspirasis')->latest()->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate(['ket_kategori' => 'required|string|max:30|unique:kategoris,ket_kategori']);
        Kategori::create(['ket_kategori' => $request->ket_kategori]);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate(['ket_kategori' => 'required|string|max:30|unique:kategoris,ket_kategori,' . $kategori->id_kategori . ',id_kategori']);
        $kategori->update(['ket_kategori' => $request->ket_kategori]);
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
