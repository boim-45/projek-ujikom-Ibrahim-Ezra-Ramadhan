<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\BimbinganKonseling;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalPelanggaran = Pelanggaran::where('status_verifikasi', 'verified')->count();
        $totalPrestasi = Prestasi::where('status_verifikasi', 'verified')->count();
        $totalBimbingan = BimbinganKonseling::count();
        $pelanggaranMenunggu = Pelanggaran::where('status_verifikasi', 'pending')->count();
        $prestasiMenunggu = Prestasi::where('status_verifikasi', 'pending')->count();
        
        // Top 5 siswa dengan prestasi tertinggi
        $topPrestasi = DB::table('prestasis')
            ->join('siswas', 'prestasis.siswa_id', '=', 'siswas.siswa_id')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.kelas_id')
            ->select('siswas.nama_siswa', 'kelas.nama_kelas', DB::raw('SUM(prestasis.poin) as total_poin'))
            ->where('prestasis.status_verifikasi', 'verified')
            ->groupBy('siswas.siswa_id', 'siswas.nama_siswa', 'kelas.nama_kelas')
            ->orderBy('total_poin', 'desc')
            ->limit(5)
            ->get();
            
        // Top 5 siswa dengan pelanggaran tertinggi
        $topPelanggaran = DB::table('pelanggarans')
            ->join('siswas', 'pelanggarans.siswa_id', '=', 'siswas.siswa_id')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.kelas_id')
            ->select('siswas.nama_siswa', 'kelas.nama_kelas', DB::raw('SUM(pelanggarans.poin) as total_poin'))
            ->where('pelanggarans.status_verifikasi', 'verified')
            ->groupBy('siswas.siswa_id', 'siswas.nama_siswa', 'kelas.nama_kelas')
            ->orderBy('total_poin', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.index', compact(
            'totalSiswa', 'totalGuru', 'totalPelanggaran', 'totalPrestasi', 
            'totalBimbingan', 'pelanggaranMenunggu', 'prestasiMenunggu',
            'topPrestasi', 'topPelanggaran'
        ));
    }
}
