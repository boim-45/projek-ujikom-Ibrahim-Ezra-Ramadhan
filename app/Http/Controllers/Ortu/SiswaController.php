<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Orangtua;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function pelanggaran()
    {
        $user = Auth::user();
        $orangtua = Orangtua::with('siswa')->where('user_id', $user->user_id)->first();
        
        if (!$orangtua || !$orangtua->siswa) {
            return view('ortu.siswa-pelanggaran', ['error' => 'Data anak tidak ditemukan.']);
        }
        
        $anak = $orangtua->siswa;
        $pelanggarans = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->latest('tanggal')
            ->get();
            
        $totalPoin = $pelanggarans->sum('poin');
        
        return view('ortu.siswa-pelanggaran', compact('anak', 'pelanggarans', 'totalPoin'));
    }
    
    public function prestasi()
    {
        $user = Auth::user();
        $orangtua = Orangtua::with('siswa')->where('user_id', $user->user_id)->first();
        
        if (!$orangtua || !$orangtua->siswa) {
            return view('ortu.siswa-prestasi', ['error' => 'Data anak tidak ditemukan.']);
        }
        
        $anak = $orangtua->siswa;
        $prestasis = Prestasi::with(['jenisPrestasi', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $anak->siswa_id)
            ->where('status_verifikasi', 'verified')
            ->latest('tanggal')
            ->get();
            
        $totalPoin = $prestasis->sum('poin');
        
        return view('ortu.siswa-prestasi', compact('anak', 'prestasis', 'totalPoin'));
    }
}