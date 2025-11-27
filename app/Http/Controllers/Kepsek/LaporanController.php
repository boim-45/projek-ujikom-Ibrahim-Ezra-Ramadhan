<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\BimbinganKonseling;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('kepsek.laporan');
    }
    
    public function generate(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_laporan' => 'required|in:pelanggaran,prestasi,bimbingan,gabungan,statistik'
        ]);
        
        $data = [];
        
        if ($request->jenis_laporan == 'pelanggaran' || $request->jenis_laporan == 'gabungan') {
            $data['pelanggarans'] = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat'])
                ->whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->get();
        }
        
        if ($request->jenis_laporan == 'prestasi' || $request->jenis_laporan == 'gabungan') {
            $data['prestasis'] = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat'])
                ->whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->get();
        }
        
        if ($request->jenis_laporan == 'bimbingan' || $request->jenis_laporan == 'gabungan') {
            $data['bimbingans'] = BimbinganKonseling::with(['siswa.kelas', 'guruKonselor'])
                ->whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->get();
        }
        
        if ($request->jenis_laporan == 'statistik') {
            $data['statistik'] = [
                'total_siswa' => Siswa::count(),
                'total_pelanggaran' => Pelanggaran::whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai])->count(),
                'total_prestasi' => Prestasi::whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai])->count(),
                'total_bimbingan' => BimbinganKonseling::whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai])->count(),
                'pelanggaran_per_kelas' => Pelanggaran::with('siswa.kelas')
                    ->whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai])
                    ->get()
                    ->groupBy('siswa.kelas.nama_kelas')
                    ->map->count(),
                'prestasi_per_kelas' => Prestasi::with('siswa.kelas')
                    ->whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai])
                    ->get()
                    ->groupBy('siswa.kelas.nama_kelas')
                    ->map->count()
            ];
        }
        
        $data['request'] = $request;
        
        $pdf = Pdf::loadView('kepsek.laporan', $data);
        
        return $pdf->download('laporan-kepsek.pdf');
    }
}