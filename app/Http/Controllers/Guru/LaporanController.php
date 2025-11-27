<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggaran;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function laporan()
    {
        $user = Auth::user();
        $guru = $user->guru;
        
        if (!$guru) {
            return view('guru.laporan', [
                'error' => 'Data guru tidak ditemukan. Silakan hubungi admin.',
                'pelanggarans' => collect()
            ]);
        }
        
        $pelanggarans = Pelanggaran::with(['siswa', 'jenisPelanggaran', 'tahunAjaran'])
            ->where('guru_pencatat', $guru->guru_id)
            ->where('status_verifikasi', 'Diverifikasi')
            ->get();
            
        return view('guru.laporan', compact('pelanggarans'));
    }
}
