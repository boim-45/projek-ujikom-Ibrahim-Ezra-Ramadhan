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
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function laporan(Request $request)
    {
        $user = Auth::user();
        
        // Ambil kelas yang diwali kelaskan
        $kelas = Kelas::where('wali_kelas_id', $user->user_id)->first();
        
        if (!$kelas) {
            return view('wali.laporan', [
                'siswaList' => collect(),
                'kelas' => null,
                'bulan' => $request->bulan ?? date('m'),
                'tahun' => $request->tahun ?? date('Y')
            ]);
        }
        
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        
        // Ambil data siswa dengan pelanggaran dan prestasi
        $siswaList = Siswa::where('kelas_id', $kelas->kelas_id)
            ->with(['pelanggaran' => function($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal_pelanggaran', $bulan)
                      ->whereYear('tanggal_pelanggaran', $tahun)
                      ->where('status_verifikasi', 'Terverifikasi')
                      ->with('jenisPelanggaran');
            }, 'prestasi' => function($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal_prestasi', $bulan)
                      ->whereYear('tanggal_prestasi', $tahun)
                      ->where('status_verifikasi', 'Terverifikasi')
                      ->with('jenisPrestasi');
            }])
            ->get()
            ->map(function($siswa) {
                $siswa->total_poin_pelanggaran = $siswa->pelanggaran->sum(function($p) {
                    return $p->jenisPelanggaran->poin ?? 0;
                });
                $siswa->total_poin_prestasi = $siswa->prestasi->sum(function($p) {
                    return $p->jenisPrestasi->poin ?? 0;
                });
                return $siswa;
            });
        
        return view('wali.laporan', compact('siswaList', 'kelas', 'bulan', 'tahun'));
    }
    
    public function generatePDF(Request $request)
    {
        $user = Auth::user();
        $kelas = Kelas::where('wali_kelas_id', $user->user_id)->first();
        
        if (!$kelas) {
            return redirect()->back()->with('error', 'Anda tidak memiliki kelas yang diwali kelaskan');
        }
        
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        
        $siswaList = Siswa::where('kelas_id', $kelas->kelas_id)
            ->with(['pelanggaran' => function($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal_pelanggaran', $bulan)
                      ->whereYear('tanggal_pelanggaran', $tahun)
                      ->where('status_verifikasi', 'Terverifikasi')
                      ->with('jenisPelanggaran');
            }, 'prestasi' => function($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal_prestasi', $bulan)
                      ->whereYear('tanggal_prestasi', $tahun)
                      ->where('status_verifikasi', 'Terverifikasi')
                      ->with('jenisPrestasi');
            }])
            ->get()
            ->map(function($siswa) {
                $siswa->total_poin_pelanggaran = $siswa->pelanggaran->sum(function($p) {
                    return $p->jenisPelanggaran->poin ?? 0;
                });
                $siswa->total_poin_prestasi = $siswa->prestasi->sum(function($p) {
                    return $p->jenisPrestasi->poin ?? 0;
                });
                return $siswa;
            });
        
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $data = [
            'siswaList' => $siswaList,
            'kelas' => $kelas,
            'bulan' => $namaBulan[$bulan],
            'tahun' => $tahun,
            'waliKelas' => $guru->nama_guru
        ];
        
        $pdf = Pdf::loadView('wali.laporan-pdf', $data);
        $filename = "Laporan_Kelas_{$kelas->nama_kelas}_{$bulan}_{$tahun}.pdf";
        
        return $pdf->download($filename);
    }
}