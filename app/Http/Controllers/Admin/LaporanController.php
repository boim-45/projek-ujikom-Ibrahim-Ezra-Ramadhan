<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\BimbinganKonseling;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function laporan()
    {
        return view('admin.laporan');
    }
    
    public function generate(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_laporan' => 'required|in:pelanggaran,prestasi,bimbingan,gabungan'
        ]);
        
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $jenisLaporan = $request->jenis_laporan;
        
        $data = [];
        
        if ($jenisLaporan == 'pelanggaran' || $jenisLaporan == 'gabungan') {
            $data['pelanggarans'] = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat'])
                ->whereBetween('created_at', [$tanggalMulai, $tanggalSelesai])
                ->get();
        }
        
        if ($jenisLaporan == 'prestasi' || $jenisLaporan == 'gabungan') {
            $data['prestasis'] = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat'])
                ->whereBetween('created_at', [$tanggalMulai, $tanggalSelesai])
                ->get();
        }
        
        if ($jenisLaporan == 'bimbingan' || $jenisLaporan == 'gabungan') {
            $data['bimbingans'] = BimbinganKonseling::with(['siswa.kelas', 'guruKonselor'])
                ->whereBetween('created_at', [$tanggalMulai, $tanggalSelesai])
                ->get();
        }
        
        $data['tanggal_mulai'] = $tanggalMulai;
        $data['tanggal_selesai'] = $tanggalSelesai;
        $data['jenis_laporan'] = $jenisLaporan;
        
        $pdf = Pdf::loadView('admin.laporan-pdf', $data);
        return $pdf->download('laporan-admin-' . $jenisLaporan . '-' . date('Y-m-d') . '.pdf');
    }
}
