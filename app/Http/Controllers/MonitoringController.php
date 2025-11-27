<?php

namespace App\Http\Controllers;

use App\Models\MonitoringPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get students with their total violation points
        $siswaData = Siswa::with(['kelas', 'pelanggaran.jenisPelanggaran'])
            ->get()
            ->map(function ($siswa) {
                $totalPoin = $siswa->pelanggaran->sum('poin');
                $status = MonitoringPelanggaran::getStatusByPoin($totalPoin);
                
                return [
                    'siswa' => $siswa,
                    'total_poin' => $totalPoin,
                    'status' => $status,
                    'pelanggaran_count' => $siswa->pelanggaran->count(),
                    'monitoring' => MonitoringPelanggaran::whereHas('pelanggaran', function($q) use ($siswa) {
                        $q->where('siswa_id', $siswa->siswa_id);
                    })->with('guru')->latest()->first()
                ];
            })
            ->filter(function($data) {
                return $data['total_poin'] > 0; // Only show students with violations
            })
            ->sortByDesc('total_poin');
        
        // Monitoring Prestasi
        $prestasiData = \App\Models\Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat'])
            ->where('status_verifikasi', 'verified')
            ->latest()
            ->get();
        
        // Monitoring Sanksi
        $sanksiData = \App\Models\Sanksi::with(['pelanggaran.siswa.kelas', 'pelanggaran.jenisPelanggaran', 'jenisSanksi'])
            ->latest()
            ->get();
        
        // Monitoring Pelaksanaan Sanksi
        $pelaksanaanSanksiData = \App\Models\PelaksanaanSanksi::with(['sanksi.pelanggaran.siswa.kelas', 'sanksi.jenisSanksi', 'guruPengawas'])
            ->latest()
            ->get();
        
        // Monitoring BK
        $bkData = \App\Models\BimbinganKonseling::with(['siswa.kelas', 'guruKonselor'])
            ->latest()
            ->get();
            
        return view('monitoring.index', compact('siswaData', 'prestasiData', 'sanksiData', 'pelaksanaanSanksiData', 'bkData', 'user'));
    }
    
    public function show($siswaId)
    {
        $siswa = Siswa::with([
            'kelas', 
            'pelanggaran.jenisPelanggaran.sanksi', 
            'pelanggaran.guruPencatat',
            'prestasi.jenisPrestasi',
            'prestasi.guruPencatat',
            'bimbinganKonseling.guruKonselor'
        ])->where('siswa_id', $siswaId)->firstOrFail();
            
        $totalPoin = $siswa->pelanggaran->sum('poin');
        $status = MonitoringPelanggaran::getStatusByPoin($totalPoin);
        
        // Monitoring pelanggaran
        $monitoring = MonitoringPelanggaran::whereHas('pelanggaran', function($q) use ($siswaId) {
            $q->where('siswa_id', $siswaId);
        })->with(['guru', 'pelanggaran'])->get();
        
        // Sanksi dan pelaksanaan sanksi
        $sanksis = \App\Models\Sanksi::whereHas('pelanggaran', function($q) use ($siswaId) {
            $q->where('siswa_id', $siswaId);
        })->with(['pelanggaran.jenisPelanggaran', 'jenisSanksi'])->get();
        
        $pelaksanaanSanksis = \App\Models\PelaksanaanSanksi::whereHas('sanksi.pelanggaran', function($q) use ($siswaId) {
            $q->where('siswa_id', $siswaId);
        })->with(['sanksi.jenisSanksi', 'guruPengawas'])->get();
        
        return view('monitoring.detail', compact('siswa', 'totalPoin', 'status', 'monitoring', 'sanksis', 'pelaksanaanSanksis'));
    }
    
    // Monitoring is read-only
}