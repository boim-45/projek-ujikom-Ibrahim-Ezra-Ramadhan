<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function history()
    {
        $user = Auth::user();
        $guru = $user->guru;
        
        if (!$guru) {
            return view('guru.history', [
                'error' => 'Data guru tidak ditemukan. Silakan hubungi admin.',
                'pelanggarans' => collect(),
                'prestasis' => collect()
            ]);
        }
        
        $pelanggarans = Pelanggaran::with(['siswa', 'jenisPelanggaran', 'tahunAjaran'])
            ->where('guru_pencatat', $guru->guru_id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        $prestasis = Prestasi::with(['siswa', 'jenisPrestasi', 'tahunAjaran'])
            ->where('guru_pencatat', $guru->guru_id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('guru.history', compact('pelanggarans', 'prestasis'));
    }
}
