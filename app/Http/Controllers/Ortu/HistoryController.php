<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get anak data
        $anak = null;
        if ($user->siswa_id) {
            $anak = Siswa::with('kelas')->where('id', $user->siswa_id)->first();
        }
        
        if (!$anak) {
            return view('ortu.history', [
                'error' => 'Data anak tidak ditemukan. Silakan hubungi admin untuk mengatur koneksi dengan data anak Anda.',
                'anak' => null,
                'pelanggarans' => collect(),
                'prestasis' => collect()
            ]);
        }
        
        // Get all pelanggaran and prestasi for the child
        $pelanggarans = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $anak->id)
            ->latest()
            ->get();
            
        $prestasis = Prestasi::with(['jenisPrestasi', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $anak->id)
            ->latest()
            ->get();
            
        return view('ortu.history', compact('anak', 'pelanggarans', 'prestasis'));
    }
}