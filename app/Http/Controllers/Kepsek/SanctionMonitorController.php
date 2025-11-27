<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Sanksi;
use App\Models\PelaksanaanSanksi;

class SanctionMonitorController extends Controller
{
    public function index()
    {
        $sanksis = Sanksi::with(['pelanggaran.siswa.kelas', 'pelanggaran.jenisPelanggaran', 'jenisSanksi'])
            ->latest()
            ->get();
            
        $pelaksanaanSanksis = PelaksanaanSanksi::with(['sanksi.pelanggaran.siswa', 'sanksi.jenisSanksi'])
            ->latest()
            ->get();
            
        // Statistics
        $totalSanksi = $sanksis->count();
        $sanksiTuntas = $sanksis->where('status', 'Tuntas')->count();
        $sanksiDikerjakan = $sanksis->where('status', 'Dikerjakan')->count();
        $sanksiTerlambat = $sanksis->where('status', 'Terlambat')->count();
        
        return view('kepsek.sanction-monitor', compact(
            'sanksis', 'pelaksanaanSanksis', 'totalSanksi', 
            'sanksiTuntas', 'sanksiDikerjakan', 'sanksiTerlambat'
        ));
    }
}