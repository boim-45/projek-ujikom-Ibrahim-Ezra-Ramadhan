<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Orangtua;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\BimbinganKonseling;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orangtua = Orangtua::with('siswa.kelas')->where('user_id', $user->user_id)->first();
        
        if (!$orangtua || !$orangtua->siswa) {
            return view('ortu.progress', ['error' => 'Data anak tidak ditemukan.']);
        }
        
        $anak = $orangtua->siswa;
        
        // Recent bimbingan
        $recentBimbingan = BimbinganKonseling::with('guruKonselor')
            ->where('siswa_id', $anak->siswa_id)
            ->latest()
            ->take(10)
            ->get();
        
        // Total statistics - only verified
        $totalPoin = Pelanggaran::where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->sum('poin');
        $totalPrestasi = Prestasi::where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->count();
        $totalBimbingan = BimbinganKonseling::where('siswa_id', $anak->siswa_id)->count();
        
        return view('ortu.progress', compact(
            'anak', 
            'recentBimbingan',
            'totalPoin',
            'totalPrestasi',
            'totalBimbingan'
        ));
    }
}