<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistics
        $totalPelanggaran = Pelanggaran::where('status_verifikasi', 'verified')->count();
        $totalPrestasi = Prestasi::where('status_verifikasi', 'verified')->count();
        $totalSiswa = Siswa::count();
        $pelanggaranBulanIni = Pelanggaran::where('status_verifikasi', 'verified')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();
        
        // Recent data
        $recentPelanggaran = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran'])
            ->where('status_verifikasi', 'verified')
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();
            
        $recentPrestasi = Prestasi::with(['siswa.kelas', 'jenisPrestasi'])
            ->where('status_verifikasi', 'verified')
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();
            
        return view('kesiswaan.dashboard', compact(
            'totalPelanggaran',
            'totalPrestasi', 
            'totalSiswa',
            'pelanggaranBulanIni',
            'recentPelanggaran',
            'recentPrestasi'
        ));
    }
}