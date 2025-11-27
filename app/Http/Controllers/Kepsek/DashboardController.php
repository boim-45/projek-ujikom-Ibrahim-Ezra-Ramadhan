<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\BimbinganKonseling;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Overall statistics - only verified
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalPelanggaran = Pelanggaran::where('status_verifikasi', 'verified')->count();
        $totalPrestasi = Prestasi::where('status_verifikasi', 'verified')->count();
        $totalBimbingan = BimbinganKonseling::count();
        
        // Monthly statistics - only verified
        $pelanggaranBulanIni = Pelanggaran::where('status_verifikasi', 'verified')
            ->whereMonth('created_at', now()->month)
            ->count();
        $prestasiBulanIni = Prestasi::where('status_verifikasi', 'verified')
            ->whereMonth('created_at', now()->month)
            ->count();
        
        // Top violations - only verified
        $topPelanggaran = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran'])
            ->where('status_verifikasi', 'verified')
            ->selectRaw('siswa_id, COUNT(*) as total')
            ->groupBy('siswa_id')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();
            
        // Recent activities - only verified
        $recentPelanggaran = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat'])
            ->where('status_verifikasi', 'verified')
            ->latest()
            ->take(5)
            ->get();
            
        $recentPrestasi = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat'])
            ->where('status_verifikasi', 'verified')
            ->latest()
            ->take(5)
            ->get();
            
        return view('kepsek.dashboard', compact(
            'totalSiswa',
            'totalGuru',
            'totalPelanggaran',
            'totalPrestasi',
            'totalBimbingan',
            'pelanggaranBulanIni',
            'prestasiBulanIni',
            'topPelanggaran',
            'recentPelanggaran',
            'recentPrestasi'
        ));
    }
}