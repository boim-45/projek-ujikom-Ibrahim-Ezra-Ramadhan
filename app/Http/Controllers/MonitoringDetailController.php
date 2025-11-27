<?php

namespace App\Http\Controllers;

use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\BimbinganKonseling;
use App\Models\PelaksanaanSanksi;
use Illuminate\Http\Request;

class MonitoringDetailController extends Controller
{
    public function pelanggaran()
    {
        $pelanggarans = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat'])
            ->orderBy('tanggal', 'desc')
            ->get();
            
        return view('monitoring.pelanggaran', compact('pelanggarans'));
    }
    
    public function prestasi()
    {
        $prestasis = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat'])
            ->orderBy('tanggal', 'desc')
            ->get();
            
        return view('monitoring.prestasi', compact('prestasis'));
    }
    
    public function sanksi()
    {
        $sanksis = Sanksi::with(['pelanggaran.siswa.kelas', 'pelanggaran.jenisPelanggaran'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('monitoring.sanksi', compact('sanksis'));
    }
    
    public function konseling()
    {
        $konselings = BimbinganKonseling::with(['siswa.kelas', 'guruKonselor'])
            ->orderBy('tanggal_konseling', 'desc')
            ->get();
            
        return view('monitoring.konseling', compact('konselings'));
    }
    
    public function pelaksanaanSanksi()
    {
        $pelaksanaans = PelaksanaanSanksi::with([
                'sanksi.pelanggaran.siswa.kelas', 
                'sanksi.pelanggaran.jenisPelanggaran', 
                'guruPengawas'
            ])
            ->whereHas('sanksi.pelanggaran.siswa')
            ->orderBy('tanggal_pelaksanaan', 'desc')
            ->get();
            
        return view('monitoring.pelaksanaan-sanksi', compact('pelaksanaans'));
    }
}