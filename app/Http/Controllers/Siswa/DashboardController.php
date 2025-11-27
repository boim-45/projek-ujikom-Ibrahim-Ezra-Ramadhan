<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $siswa = Siswa::where('user_id', $user->user_id)->with('kelas')->first();
        
        if (!$siswa) {
            return view('siswa.dashboard', [
                'error' => 'Data siswa tidak ditemukan. Silakan hubungi admin.',
                'siswa' => null
            ]);
        }
        
        $tahunAktif = TahunAjaran::where('status_aktif', true)->first();
        
        // Statistics
        $totalPelanggaran = Pelanggaran::where('siswa_id', $siswa->siswa_id)->count();
        $totalPrestasi = Prestasi::where('siswa_id', $siswa->siswa_id)->count();
        $totalPoinPelanggaran = Pelanggaran::where('siswa_id', $siswa->siswa_id)
            ->where('status_verifikasi', 'verified')->sum('poin');
        $totalPoinPrestasi = Prestasi::where('siswa_id', $siswa->siswa_id)
            ->where('status_verifikasi', 'verified')->sum('poin');
        $totalSanksi = Sanksi::whereHas('pelanggaran', function($q) use ($siswa) {
            $q->where('siswa_id', $siswa->siswa_id);
        })->count();
        
        // Current year statistics
        $pelanggaranTahunIni = 0;
        $prestasiTahunIni = 0;
        if ($tahunAktif) {
            $pelanggaranTahunIni = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                ->where('tahun_ajaran_id', $tahunAktif->tahun_ajaran_id)->count();
            $prestasiTahunIni = Prestasi::where('siswa_id', $siswa->siswa_id)
                ->where('tahun_ajaran_id', $tahunAktif->tahun_ajaran_id)->count();
        }
        
        // Recent data
        $recentPelanggaran = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $siswa->siswa_id)
            ->latest('tanggal')
            ->take(5)
            ->get();
            
        $recentPrestasi = Prestasi::with(['jenisPrestasi', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $siswa->siswa_id)
            ->latest('tanggal')
            ->take(5)
            ->get();
            
        return view('siswa.dashboard', compact(
            'siswa',
            'totalPelanggaran',
            'totalPrestasi',
            'totalPoinPelanggaran',
            'totalPoinPrestasi',
            'totalSanksi',
            'pelanggaranTahunIni',
            'prestasiTahunIni',
            'recentPelanggaran',
            'recentPrestasi',
            'tahunAktif'
        ));
    }
}