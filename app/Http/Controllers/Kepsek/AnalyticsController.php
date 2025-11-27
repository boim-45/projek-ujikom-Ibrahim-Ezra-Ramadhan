<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {

        
        // Class statistics - only verified
        $kelasStats = Kelas::with(['siswa'])
            ->get()
            ->map(function($kelas) {
                $totalPelanggaran = Pelanggaran::whereIn('siswa_id', $kelas->siswa->pluck('siswa_id'))
                    ->where('status_verifikasi', 'verified')
                    ->count();
                $totalPrestasi = Prestasi::whereIn('siswa_id', $kelas->siswa->pluck('siswa_id'))
                    ->where('status_verifikasi', 'verified')
                    ->count();
                    
                return [
                    'nama_kelas' => $kelas->nama_kelas,
                    'total_siswa' => $kelas->siswa->count(),
                    'total_pelanggaran' => $totalPelanggaran,
                    'total_prestasi' => $totalPrestasi,
                    'rasio_pp' => $totalPelanggaran > 0 ? round($totalPrestasi / $totalPelanggaran, 2) : 0
                ];
            });
        
        // Top violators - only verified
        $topViolators = Siswa::with('kelas')
            ->withCount(['pelanggaran' => function($q) {
                $q->where('status_verifikasi', 'verified');
            }])
            ->having('pelanggaran_count', '>', 0)
            ->orderBy('pelanggaran_count', 'desc')
            ->take(10)
            ->get();
            
        // Top achievers - only verified
        $topAchievers = Siswa::with('kelas')
            ->withCount(['prestasi' => function($q) {
                $q->where('status_verifikasi', 'verified');
            }])
            ->having('prestasi_count', '>', 0)
            ->orderBy('prestasi_count', 'desc')
            ->take(10)
            ->get();
        
        return view('kepsek.analytics', compact(
            'kelasStats', 'topViolators', 'topAchievers'
        ));
    }
}