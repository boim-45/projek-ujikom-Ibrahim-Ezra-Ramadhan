<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil kelas yang diwali kelaskan
        $kelas = Kelas::where('wali_kelas_id', $user->user_id)->first();
        
        if (!$kelas) {
            return view('wali.index', [
                'totalSiswa' => 0,
                'totalPelanggaran' => 0,
                'totalPrestasi' => 0,
                'pelanggaranVerified' => 0,
                'prestasiKelas' => 0,
                'topPrestasi' => collect(),
                'topPelanggaran' => collect(),
                'kelas' => null
            ]);
        }
        
        // Statistik siswa di kelas
        $totalSiswa = Siswa::where('kelas_id', $kelas->kelas_id)->count();
        
        // Total pelanggaran siswa di kelas (semua status)
        $totalPelanggaran = Pelanggaran::whereHas('siswa', function($query) use ($kelas) {
            $query->where('kelas_id', $kelas->kelas_id);
        })->count();
        
        // Total prestasi siswa di kelas (semua status)
        $totalPrestasi = Prestasi::whereHas('siswa', function($query) use ($kelas) {
            $query->where('kelas_id', $kelas->kelas_id);
        })->count();
        
        // Pelanggaran terverifikasi
        $pelanggaranVerified = Pelanggaran::whereHas('siswa', function($query) use ($kelas) {
            $query->where('kelas_id', $kelas->kelas_id);
        })->where('status_verifikasi', 'verified')->count();
        
        // Prestasi siswa kelas (semua status)
        $prestasiKelas = Prestasi::whereHas('siswa', function($query) use ($kelas) {
            $query->where('kelas_id', $kelas->kelas_id);
        })->count();
        
        // Top 5 siswa dengan prestasi tertinggi di kelas
        $topPrestasi = DB::table('prestasis')
            ->join('siswas', 'prestasis.siswa_id', '=', 'siswas.siswa_id')
            ->join('jenis_prestasis', 'prestasis.jenis_prestasi_id', '=', 'jenis_prestasis.jenis_prestasi_id')
            ->where('siswas.kelas_id', $kelas->kelas_id)
            ->where('prestasis.status_verifikasi', 'verified')
            ->select('siswas.nama_siswa', DB::raw('SUM(prestasis.poin) as total_poin'))
            ->groupBy('siswas.siswa_id', 'siswas.nama_siswa')
            ->orderBy('total_poin', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) use ($kelas) {
                $item->nama_kelas = $kelas->nama_kelas;
                return $item;
            });
        
        // Top 5 siswa dengan pelanggaran tertinggi di kelas
        $topPelanggaran = DB::table('pelanggarans')
            ->join('siswas', 'pelanggarans.siswa_id', '=', 'siswas.siswa_id')
            ->join('jenis_pelanggarans', 'pelanggarans.jenis_pelanggaran_id', '=', 'jenis_pelanggarans.jenis_pelanggaran_id')
            ->where('siswas.kelas_id', $kelas->kelas_id)
            ->where('pelanggarans.status_verifikasi', 'verified')
            ->select('siswas.nama_siswa', DB::raw('SUM(pelanggarans.poin) as total_poin'))
            ->groupBy('siswas.siswa_id', 'siswas.nama_siswa')
            ->orderBy('total_poin', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) use ($kelas) {
                $item->nama_kelas = $kelas->nama_kelas;
                return $item;
            });
            
        return view('wali.index', compact(
            'totalSiswa', 'totalPelanggaran', 'totalPrestasi', 
            'pelanggaranVerified', 'prestasiKelas',
            'topPrestasi', 'topPelanggaran', 'kelas'
        ));
    }
}