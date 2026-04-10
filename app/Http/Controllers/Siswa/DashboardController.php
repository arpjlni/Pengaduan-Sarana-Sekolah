<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;

class DashboardController extends Controller
{
    public function index()
    {
        $nis        = session('siswa_nis');
        $total      = Aspirasi::where('nis', $nis)->count();
        $menunggu   = Aspirasi::where('nis', $nis)->where('status', 'Menunggu')->count();
        $proses     = Aspirasi::where('nis', $nis)->where('status', 'Proses')->count();
        $selesai    = Aspirasi::where('nis', $nis)->where('status', 'Selesai')->count();

        return view('siswa.dashboard', compact('total', 'menunggu', 'proses', 'selesai'));
    }
}
