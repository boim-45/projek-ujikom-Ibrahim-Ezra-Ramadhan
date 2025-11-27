<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Orangtua;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\BimbinganKonseling;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orangtua = Orangtua::with('siswa')->where('user_id', $user->user_id)->first();
        
        if (!$orangtua || !$orangtua->siswa) {
            return view('ortu.notifikasi', ['error' => 'Data anak tidak ditemukan.']);
        }
        
        $anak = $orangtua->siswa;
        
        // Get recent notifications (last 30 days) - only verified
        $pelanggaranBaru = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat'])
            ->where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->where('created_at', '>=', now()->subDays(30))
            ->latest()
            ->get();
            
        $prestasiBaru = Prestasi::with(['jenisPrestasi', 'guruPencatat'])
            ->where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->where('created_at', '>=', now()->subDays(30))
            ->latest()
            ->get();
            
        $bimbinganBaru = BimbinganKonseling::with(['guruKonselor', 'guruKonselor.user'])
            ->where('siswa_id', $anak->siswa_id)
            ->where('tanggal_konseling', '>=', now()->subDays(30))
            ->orderBy('tanggal_konseling', 'desc')
            ->get();
        
        return view('ortu.notifikasi', compact('anak', 'pelanggaranBaru', 'prestasiBaru', 'bimbinganBaru'));
    }
}