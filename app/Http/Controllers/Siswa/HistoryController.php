<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get siswa data
        $siswa = null;
        if ($user->siswa_id) {
            $siswa = Siswa::with('kelas')->where('siswa_id', $user->siswa_id)->first();
        }
        
        if (!$siswa) {
            return view('siswa.history', [
                'error' => 'Data siswa tidak ditemukan. Silakan hubungi admin.',
                'siswa' => null,
                'pelanggarans' => collect(),
                'prestasis' => collect(),
                'sanksis' => collect()
            ]);
        }
        
        // Get all data for the student
        $pelanggarans = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $siswa->siswa_id)
            ->latest()
            ->get();
            
        $prestasis = Prestasi::with(['jenisPrestasi', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $siswa->siswa_id)
            ->latest()
            ->get();
            
        $sanksis = Sanksi::with(['pelanggaran.jenisPelanggaran', 'jenisSanksi'])
            ->whereHas('pelanggaran', function($q) use ($siswa) {
                $q->where('siswa_id', $siswa->siswa_id);
            })
            ->latest()
            ->get();
            
        return view('siswa.history', compact('siswa', 'pelanggarans', 'prestasis', 'sanksis'));
    }
}