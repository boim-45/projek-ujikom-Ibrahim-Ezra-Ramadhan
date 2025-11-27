<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\BimbinganKonseling;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistics for BK dashboard
        $totalBimbingan = BimbinganKonseling::where('guru_konselor', $user->guru_id)->count();
        $bimbinganBulanIni = BimbinganKonseling::where('guru_konselor', $user->guru_id)
            ->whereMonth('created_at', now()->month)
            ->count();
        $siswaUnik = BimbinganKonseling::where('guru_konselor', $user->guru_id)
            ->distinct('siswa_id')
            ->count();
        
        // Recent bimbingan
        $recentBimbingan = BimbinganKonseling::with(['siswa.kelas'])
            ->where('guru_konselor', $user->guru_id)
            ->latest()
            ->take(5)
            ->get();
            
        return view('bk.dashboard', compact(
            'totalBimbingan', 
            'bimbinganBulanIni', 
            'siswaUnik', 
            'recentBimbingan'
        ));
    }
}