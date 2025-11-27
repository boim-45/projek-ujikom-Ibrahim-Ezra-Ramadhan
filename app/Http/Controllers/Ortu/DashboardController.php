<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\Orangtua;
use App\Models\BimbinganKonseling;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get orangtua data dan anak yang terkait
        $orangtua = Orangtua::with('siswa.kelas')->where('user_id', $user->user_id)->first();
        
        if (!$orangtua || !$orangtua->siswa) {
            return view('ortu.dashboard', [
                'error' => 'Data anak tidak ditemukan. Silakan hubungi admin untuk mengatur koneksi dengan data anak Anda.',
                'anak' => null
            ]);
        }
        
        $anak = $orangtua->siswa;
        
        // Statistics for anak - only verified
        $totalPelanggaran = Pelanggaran::where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->count();
        $totalPrestasi = Prestasi::where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->count();
        $totalBimbingan = BimbinganKonseling::where('siswa_id', $anak->siswa_id)->count();
        $pelanggaranBulanIni = Pelanggaran::where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->whereMonth('created_at', now()->month)
            ->count();
        $totalPoin = Pelanggaran::where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->sum('poin');
        
        // Recent data - only verified
        $recentPelanggaran = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat'])
            ->where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->latest()
            ->take(5)
            ->get();
            
        $recentPrestasi = Prestasi::with(['jenisPrestasi', 'guruPencatat'])
            ->where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->latest()
            ->take(5)
            ->get();
            
        return view('ortu.dashboard', compact(
            'anak',
            'orangtua',
            'totalPelanggaran',
            'totalPrestasi',
            'totalBimbingan',
            'pelanggaranBulanIni',
            'totalPoin',
            'recentPelanggaran',
            'recentPrestasi'
        ));
    }
}