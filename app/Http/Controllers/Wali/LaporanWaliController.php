<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanWaliController extends Controller
{
    public function index()
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        return view('wali.laporan-wali', compact('tahunAjarans'));
    }
    
    public function generate(Request $request)
    {
        $type = $request->type;
        
        switch ($type) {
            case 'pelanggaran_kelas':
                return $this->laporanPelanggaranKelas($request);
            case 'prestasi_kelas':
                return $this->laporanPrestasiKelas($request);
            case 'sanksi_kelas':
                return $this->laporanSanksiKelas($request);
            case 'poin_semester':
                return $this->laporanPoinSemester($request);
            case 'rekap_perilaku':
                return $this->laporanRekapPerilaku($request);
            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
    }
    
    private function getKelasWali()
    {
        $user = Auth::user();
        if (!$user->guru_id) {
            return null;
        }
        
        $kelas = \App\Models\Kelas::where('wali_kelas_id', $user->guru_id)->first();
        return $kelas ? $kelas->kelas_id : null;
    }
    
    private function laporanPelanggaranKelas($request)
    {
        $kelasId = $this->getKelasWali();
        if (!$kelasId) {
            return redirect()->back()->with('error', 'Anda belum ditugaskan sebagai wali kelas');
        }
        
        $query = Pelanggaran::with(['siswa', 'jenisPelanggaran', 'guruPencatat'])
            ->whereHas('siswa', function($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        
        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        }
        
        $data = $query->orderBy('tanggal', 'desc')->get();
        
        $namaKelas = $data->first()->siswa->kelas->nama_kelas ?? 'Kelas';
        
        return $this->exportToCSV($data, 'Laporan_Pelanggaran_' . $namaKelas, [
            'Tanggal', 'NIS', 'Nama Siswa', 'Jenis Pelanggaran', 'Poin', 'Keterangan', 'Guru Pencatat', 'Status'
        ], function($item) {
            return [
                $item->tanggal->format('d/m/Y'),
                $item->siswa->nis,
                $item->siswa->nama_siswa,
                $item->jenisPelanggaran->nama_pelanggaran,
                $item->poin,
                $item->keterangan,
                $item->guruPencatat->nama_guru,
                $item->status_verifikasi
            ];
        });
    }
    
    private function laporanPrestasiKelas($request)
    {
        $kelasId = $this->getKelasWali();
        if (!$kelasId) {
            return redirect()->back()->with('error', 'Anda belum ditugaskan sebagai wali kelas');
        }
        
        $query = Prestasi::with(['siswa', 'jenisPrestasi', 'guruPencatat'])
            ->whereHas('siswa', function($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        
        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        }
        
        $data = $query->orderBy('tanggal', 'desc')->get();
        
        $namaKelas = $data->first()->siswa->kelas->nama_kelas ?? 'Kelas';
        
        return $this->exportToCSV($data, 'Laporan_Prestasi_' . $namaKelas, [
            'Tanggal', 'NIS', 'Nama Siswa', 'Jenis Prestasi', 'Tingkat', 'Poin', 'Penghargaan', 'Status'
        ], function($item) {
            return [
                $item->tanggal->format('d/m/Y'),
                $item->siswa->nis,
                $item->siswa->nama_siswa,
                $item->jenisPrestasi->nama_prestasi,
                $item->tingkat,
                $item->poin,
                $item->penghargaan,
                $item->status_verifikasi
            ];
        });
    }
    
    private function laporanSanksiKelas($request)
    {
        $kelasId = $this->getKelasWali();
        if (!$kelasId) {
            return redirect()->back()->with('error', 'Anda belum ditugaskan sebagai wali kelas');
        }
        
        $data = Sanksi::with(['pelanggaran.siswa'])
            ->whereHas('pelanggaran.siswa', function($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        $namaKelas = $data->first()->pelanggaran->siswa->kelas->nama_kelas ?? 'Kelas';
        
        return $this->exportToCSV($data, 'Laporan_Sanksi_' . $namaKelas, [
            'Tanggal', 'NIS', 'Nama Siswa', 'Jenis Sanksi', 'Status', 'Tanggal Mulai', 'Tanggal Selesai', 'Deskripsi'
        ], function($item) {
            return [
                $item->created_at->format('d/m/Y'),
                $item->pelanggaran->siswa->nis,
                $item->pelanggaran->siswa->nama_siswa,
                $item->jenis_sanksi,
                $item->status,
                $item->tanggal_mulai->format('d/m/Y'),
                $item->tanggal_selesai ? $item->tanggal_selesai->format('d/m/Y') : '-',
                $item->deskripsi_sanksi
            ];
        });
    }
    
    private function laporanPoinSemester($request)
    {
        $kelasId = $this->getKelasWali();
        if (!$kelasId) {
            return redirect()->back()->with('error', 'Anda belum ditugaskan sebagai wali kelas');
        }
        
        $tahunAjaranId = $request->tahun_ajaran_id;
        $tahunAjaran = TahunAjaran::find($tahunAjaranId);
        
        $siswas = Siswa::where('kelas_id', $kelasId)->get();
        
        $data = $siswas->map(function($siswa) use ($tahunAjaranId) {
            $query = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified');
            
            if ($tahunAjaranId) {
                $query->where('tahun_ajaran_id', $tahunAjaranId);
            }
            
            $totalPoin = $query->sum('poin');
            $jumlahPelanggaran = $query->count();
            
            $totalPrestasi = Prestasi::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->when($tahunAjaranId, function($q) use ($tahunAjaranId) {
                    $q->where('tahun_ajaran_id', $tahunAjaranId);
                })
                ->count();
            
            return [
                'nis' => $siswa->nis,
                'nama' => $siswa->nama_siswa,
                'total_poin' => $totalPoin,
                'jumlah_pelanggaran' => $jumlahPelanggaran,
                'total_prestasi' => $totalPrestasi,
                'kategori' => $totalPoin >= 30 ? 'Perlu Perhatian' : ($totalPoin >= 20 ? 'Waspada' : 'Baik')
            ];
        })->sortByDesc('total_poin');
        
        $namaKelas = $siswas->first()->kelas->nama_kelas ?? 'Kelas';
        $periode = $tahunAjaran ? $tahunAjaran->tahun_ajaran . '_' . $tahunAjaran->semester : 'Semua';
        
        return $this->exportToCSV($data, 'Laporan_Poin_' . $namaKelas . '_' . $periode, [
            'NIS', 'Nama Siswa', 'Total Poin', 'Jumlah Pelanggaran', 'Total Prestasi', 'Kategori'
        ], function($item) {
            return [
                $item['nis'],
                $item['nama'],
                $item['total_poin'],
                $item['jumlah_pelanggaran'],
                $item['total_prestasi'],
                $item['kategori']
            ];
        });
    }
    
    private function laporanRekapPerilaku($request)
    {
        $kelasId = $this->getKelasWali();
        if (!$kelasId) {
            return redirect()->back()->with('error', 'Anda belum ditugaskan sebagai wali kelas');
        }
        
        $siswas = Siswa::with('kelas')->where('kelas_id', $kelasId)->get();
        $namaKelas = $siswas->first()->kelas->nama_kelas ?? 'Kelas';
        
        $exportData = [];
        $exportData[] = ['=== REKAP PERILAKU KELAS ==='];
        $exportData[] = ['Kelas', $namaKelas];
        $exportData[] = ['Wali Kelas', Auth::user()->guru->nama_guru ?? '-'];
        $exportData[] = ['Tanggal', date('d/m/Y')];
        $exportData[] = [];
        
        $exportData[] = ['=== STATISTIK KELAS ==='];
        $totalSiswa = $siswas->count();
        $totalPelanggaran = Pelanggaran::whereHas('siswa', function($q) use ($kelasId) {
            $q->where('kelas_id', $kelasId);
        })->count();
        $totalPrestasi = Prestasi::whereHas('siswa', function($q) use ($kelasId) {
            $q->where('kelas_id', $kelasId);
        })->count();
        $totalPoin = Pelanggaran::whereHas('siswa', function($q) use ($kelasId) {
            $q->where('kelas_id', $kelasId);
        })->where('status_verifikasi', 'verified')->sum('poin');
        
        $exportData[] = ['Total Siswa', $totalSiswa];
        $exportData[] = ['Total Pelanggaran', $totalPelanggaran];
        $exportData[] = ['Total Prestasi', $totalPrestasi];
        $exportData[] = ['Total Poin Pelanggaran', $totalPoin];
        $exportData[] = ['Rata-rata Poin per Siswa', $totalSiswa > 0 ? round($totalPoin / $totalSiswa, 2) : 0];
        $exportData[] = [];
        
        $exportData[] = ['=== DETAIL PER SISWA ==='];
        $exportData[] = ['NIS', 'Nama', 'Pelanggaran', 'Poin', 'Prestasi', 'Status'];
        
        foreach ($siswas as $siswa) {
            $poin = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->sum('poin');
            $pelanggaran = Pelanggaran::where('siswa_id', $siswa->siswa_id)->count();
            $prestasi = Prestasi::where('siswa_id', $siswa->siswa_id)->count();
            $status = $poin >= 30 ? 'Perlu Perhatian' : ($poin >= 20 ? 'Waspada' : 'Baik');
            
            $exportData[] = [
                $siswa->nis,
                $siswa->nama_siswa,
                $pelanggaran,
                $poin,
                $prestasi,
                $status
            ];
        }
        
        $exportData[] = [];
        $exportData[] = ['=== KATEGORI SISWA ==='];
        $baik = $siswas->filter(function($s) {
            $poin = Pelanggaran::where('siswa_id', $s->siswa_id)->where('status_verifikasi', 'verified')->sum('poin');
            return $poin < 20;
        })->count();
        $waspada = $siswas->filter(function($s) {
            $poin = Pelanggaran::where('siswa_id', $s->siswa_id)->where('status_verifikasi', 'verified')->sum('poin');
            return $poin >= 20 && $poin < 30;
        })->count();
        $perluPerhatian = $siswas->filter(function($s) {
            $poin = Pelanggaran::where('siswa_id', $s->siswa_id)->where('status_verifikasi', 'verified')->sum('poin');
            return $poin >= 30;
        })->count();
        
        $exportData[] = ['Baik', $baik];
        $exportData[] = ['Waspada', $waspada];
        $exportData[] = ['Perlu Perhatian', $perluPerhatian];
        
        return $this->exportArrayToCSV($exportData, 'Rekap_Perilaku_' . $namaKelas);
    }
    
    private function exportToCSV($data, $filename, $headers, $callback)
    {
        $filename = $filename . '_' . date('Y-m-d_H-i-s') . '.csv';
        
        $output = fopen('php://output', 'w');
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($output, $headers, ';');
        
        foreach ($data as $item) {
            fputcsv($output, $callback($item), ';');
        }
        
        fclose($output);
        exit;
    }
    
    private function exportArrayToCSV($data, $filename)
    {
        $filename = $filename . '_' . date('Y-m-d_H-i-s') . '.csv';
        
        $output = fopen('php://output', 'w');
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        foreach ($data as $row) {
            fputcsv($output, $row, ';');
        }
        
        fclose($output);
        exit;
    }
}
