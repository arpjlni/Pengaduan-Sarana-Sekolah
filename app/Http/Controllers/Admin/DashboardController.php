<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Siswa;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $total      = Aspirasi::count();
        $menunggu   = Aspirasi::where('status', 'Menunggu')->count();
        $proses     = Aspirasi::where('status', 'Proses')->count();
        $selesai    = Aspirasi::where('status', 'Selesai')->count();
        $totalSiswa = Siswa::count();

        return view('admin.dashboard', compact('total', 'menunggu', 'proses', 'selesai', 'totalSiswa'));
    }
}
