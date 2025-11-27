<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->siswa_id) {
            return view('siswa.laporan', [
                'error' => 'Data siswa tidak ditemukan. Silakan hubungi admin.',
                'siswa' => null
            ]);
        }
        
        $siswa = $user->siswa;
        
        return view('siswa.laporan', compact('siswa'));
    }
    
    public function generate(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_laporan' => 'required|in:pelanggaran,prestasi,sanksi,gabungan'
        ]);
        
        $user = Auth::user();
        
        if (!$user->siswa_id) {
            return back()->with('error', 'Data siswa tidak ditemukan. Silakan hubungi admin.');
        }
        
        $siswa = $user->siswa()->with('kelas')->first();
        
        $data = ['siswa' => $siswa];
        
        if ($request->jenis_laporan == 'pelanggaran' || $request->jenis_laporan == 'gabungan') {
            $data['pelanggarans'] = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat'])
                ->where('siswa_id', $user->siswa_id)
                ->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->get();
        }
        
        if ($request->jenis_laporan == 'prestasi' || $request->jenis_laporan == 'gabungan') {
            $data['prestasis'] = Prestasi::with(['jenisPrestasi', 'guruPencatat'])
                ->where('siswa_id', $user->siswa_id)
                ->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->get();
        }
        
        if ($request->jenis_laporan == 'sanksi' || $request->jenis_laporan == 'gabungan') {
            $data['sanksis'] = Sanksi::with(['pelanggaran.jenisPelanggaran', 'guruPenanggungJawab'])
                ->whereHas('pelanggaran', function($q) use ($user) {
                    $q->where('siswa_id', $user->siswa_id);
                })
                ->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->get();
        }
        
        $data['request'] = $request;
        
        $pdf = Pdf::loadView('siswa.laporan-pdf', $data);
        
        return $pdf->download('laporan-' . $siswa->nama_siswa . '.pdf');
    }
}