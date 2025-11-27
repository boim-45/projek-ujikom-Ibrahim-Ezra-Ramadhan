<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Guru;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function historySendiri()
    {
        $guru = Guru::where('user_id', Auth::id())->first();
        
        $pelanggarans = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran'])
            ->where('guru_pencatat', $guru->guru_id)
            ->latest()
            ->get();
            
        $prestasis = Prestasi::with(['siswa.kelas', 'jenisPrestasi'])
            ->where('guru_pencatat', $guru->guru_id)
            ->latest()
            ->get();
            
        return view('kesiswaan.history', compact('pelanggarans', 'prestasis'));
    }
    
    public function historyAll()
    {
        $pelanggarans = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat'])
            ->where('status_verifikasi', 'verified')
            ->latest('tanggal')
            ->get();
            
        $prestasis = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat'])
            ->where('status_verifikasi', 'verified')
            ->latest('tanggal')
            ->get();
            
        return view('kesiswaan.history-all', compact('pelanggarans', 'prestasis'));
    }
}