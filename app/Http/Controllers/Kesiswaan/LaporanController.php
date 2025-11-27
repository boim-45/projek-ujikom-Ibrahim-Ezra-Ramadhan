<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('kesiswaan.laporan');
    }
    
    public function generate(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_laporan' => 'required|in:pelanggaran,prestasi,gabungan'
        ]);
        
        $data = [];
        
        if ($request->jenis_laporan == 'pelanggaran' || $request->jenis_laporan == 'gabungan') {
            $data['pelanggarans'] = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat'])
                ->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->get();
        }
        
        if ($request->jenis_laporan == 'prestasi' || $request->jenis_laporan == 'gabungan') {
            $data['prestasis'] = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat'])
                ->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->get();
        }
        
        $data['request'] = $request;
        
        $pdf = Pdf::loadView('kesiswaan.laporan-pdf', $data);
        
        return $pdf->download('laporan-kesiswaan.pdf');
    }
}