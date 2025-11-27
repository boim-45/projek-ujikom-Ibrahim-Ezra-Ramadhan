<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\BimbinganKonseling;
use App\Models\Sanksi;

class DataController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();
        $totalPelanggaran = Pelanggaran::where('status_verifikasi', 'verified')->count();
        $totalPrestasi = Prestasi::where('status_verifikasi', 'verified')->count();
        $totalBimbingan = BimbinganKonseling::count();
        $totalSanksi = Sanksi::count();
        
        $siswas = Siswa::with('kelas')->get();
        $gurus = Guru::all();
        $kelas = Kelas::all();
        
        return view('kepsek.data', compact(
            'totalSiswa', 'totalGuru', 'totalKelas', 'totalPelanggaran', 
            'totalPrestasi', 'totalBimbingan', 'totalSanksi',
            'siswas', 'gurus', 'kelas'
        ));
    }
}