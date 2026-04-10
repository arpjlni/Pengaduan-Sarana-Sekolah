<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspirasi::with(['siswa', 'kategori']);

        // Filter per tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }
        // Filter per bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }
        // Filter per siswa (NIS)
        if ($request->filled('nis')) {
            $query->where('nis', $request->nis);
        }
        // Filter per kategori
        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }
        // Filter per status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aspirasis  = $query->latest()->paginate(10)->withQueryString();
        $kategoris  = Kategori::all();
        $statusList = Aspirasi::statusList();

        return view('admin.aspirasi.index', compact('aspirasis', 'kategoris', 'statusList'));
    }

    public function show(Aspirasi $aspirasi)
    {
        $aspirasi->load(['siswa', 'kategori']);
        $statusList = Aspirasi::statusList();
        return view('admin.aspirasi.show', compact('aspirasi', 'statusList'));
    }

    public function updateStatus(Request $request, Aspirasi $aspirasi)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
        ]);

        $aspirasi->updateStatus($request->status);
        return back()->with('success', 'Status berhasil diperbarui.');
    }

    public function beriFeedback(Request $request, Aspirasi $aspirasi)
    {
        $request->validate([
            'feedback' => 'required|string|max:500',
        ]);

        $aspirasi->tambahFeedback($request->feedback);
        return back()->with('success', 'Feedback berhasil dikirim.');
    }
}
