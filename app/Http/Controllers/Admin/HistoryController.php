<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\BimbinganKonseling;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get data yang dicatat oleh admin sendiri (jika ada)
        $pelanggarans = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran'])
            ->where('guru_pencatat', $user->guru_id)
            ->latest()
            ->get();
            
        $prestasis = Prestasi::with(['siswa.kelas', 'jenisPrestasi'])
            ->where('guru_pencatat', $user->guru_id)
            ->latest()
            ->get();
            
        $bimbingans = BimbinganKonseling::with(['siswa.kelas'])
            ->where('guru_konselor', $user->guru_id)
            ->latest()
            ->get();
            
        return view('admin.history', compact('pelanggarans', 'prestasis', 'bimbingans'));
    }
}
