<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\PelaksanaanSanksi;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKepsekController extends Controller
{
    public function index()
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        $kelas = Kelas::all();
        
        return view('kepsek.laporan-kepsek', compact('tahunAjarans', 'kelas'));
    }
    
    public function generate(Request $request)
    {
        $type = $request->type;
        
        switch ($type) {
            case 'pelanggaran_sekolah':
                return $this->laporanPelanggaranSekolah($request);
            case 'sanksi':
                return $this->laporanSanksi($request);
            case 'pelaksanaan_sanksi':
                return $this->laporanPelaksanaanSanksi($request);
            case 'prestasi':
                return $this->laporanPrestasi($request);
            case 'verifikasi':
                return $this->laporanVerifikasi($request);
            case 'kelas_bermasalah':
                return $this->laporanKelasBermasalah($request);
            case 'siswa_bermasalah':
                return $this->laporanSiswaBermasalah($request);
            case 'siswa_berprestasi':
                return $this->laporanSiswaBerprestasi($request);
            case 'rekap_semester':
                return $this->laporanRekapSemester($request);
            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
    }
    
    private function laporanPelanggaranSekolah($request)
    {
        $query = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat']);
        
        if ($request->tahun_ajaran_id) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }
        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        }
        
        $data = $query->orderBy('tanggal', 'desc')->get();
        
        return $this->exportToCSV($data, 'Laporan_Pelanggaran_Sekolah', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Pelanggaran', 'Poin', 'Keterangan', 'Guru Pencatat', 'Status'
        ], function($item) {
            return [
                $item->tanggal->format('d/m/Y'),
                $item->siswa->nis,
                $item->siswa->nama_siswa,
                $item->siswa->kelas->nama_kelas ?? '-',
                $item->jenisPelanggaran->nama_pelanggaran,
                $item->poin,
                $item->keterangan,
                $item->guruPencatat->nama_guru,
                $item->status_verifikasi
            ];
        });
    }
    
    private function laporanSanksi($request)
    {
        $query = Sanksi::with(['pelanggaran.siswa.kelas']);
        
        if ($request->status_sanksi) {
            $query->where('status', $request->status_sanksi);
        }
        
        $data = $query->orderBy('created_at', 'desc')->get();
        
        return $this->exportToCSV($data, 'Laporan_Sanksi', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Status', 'Tanggal Mulai', 'Tanggal Selesai', 'Durasi'
        ], function($item) {
            $durasi = $item->tanggal_mulai && $item->tanggal_selesai 
                ? $item->tanggal_mulai->diffInDays($item->tanggal_selesai) . ' hari'
                : '-';
            return [
                $item->created_at->format('d/m/Y'),
                $item->pelanggaran->siswa->nis,
                $item->pelanggaran->siswa->nama_siswa,
                $item->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->jenis_sanksi,
                $item->status,
                $item->tanggal_mulai->format('d/m/Y'),
                $item->tanggal_selesai ? $item->tanggal_selesai->format('d/m/Y') : '-',
                $durasi
            ];
        });
    }
    
    private function laporanPelaksanaanSanksi($request)
    {
        $data = PelaksanaanSanksi::with(['sanksi.pelanggaran.siswa.kelas', 'guruPengawas'])
            ->orderBy('tanggal_pelaksanaan', 'desc')
            ->get();
        
        return $this->exportToCSV($data, 'Laporan_Pelaksanaan_Sanksi', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Deskripsi', 'Status', 'Guru Pengawas'
        ], function($item) {
            return [
                $item->tanggal_pelaksanaan->format('d/m/Y'),
                $item->sanksi->pelanggaran->siswa->nis,
                $item->sanksi->pelanggaran->siswa->nama_siswa,
                $item->sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->sanksi->jenis_sanksi,
                $item->deskripsi_pelaksanaan,
                $item->status,
                $item->guruPengawas->nama_guru ?? '-'
            ];
        });
    }
    
    private function laporanPrestasi($request)
    {
        $query = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat']);
        
        if ($request->tahun_ajaran_id) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }
        
        $data = $query->orderBy('tanggal', 'desc')->get();
        
        return $this->exportToCSV($data, 'Laporan_Prestasi', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Prestasi', 'Tingkat', 'Poin', 'Penghargaan', 'Status'
        ], function($item) {
            return [
                $item->tanggal->format('d/m/Y'),
                $item->siswa->nis,
                $item->siswa->nama_siswa,
                $item->siswa->kelas->nama_kelas ?? '-',
                $item->jenisPrestasi->nama_prestasi,
                $item->tingkat,
                $item->poin,
                $item->penghargaan,
                $item->status_verifikasi
            ];
        });
    }
    
    private function laporanVerifikasi($request)
    {
        $pelanggarans = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran'])
            ->whereIn('status_verifikasi', ['pending', 'verified', 'rejected'])
            ->get();
        
        $prestasis = Prestasi::with(['siswa.kelas', 'jenisPrestasi'])
            ->whereIn('status_verifikasi', ['pending', 'verified', 'rejected'])
            ->get();
        
        $data = [];
        $data[] = ['=== VERIFIKASI PELANGGARAN ==='];
        $data[] = ['Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis', 'Poin', 'Status'];
        
        foreach ($pelanggarans as $p) {
            $data[] = [
                $p->tanggal->format('d/m/Y'),
                $p->siswa->nis,
                $p->siswa->nama_siswa,
                $p->siswa->kelas->nama_kelas ?? '-',
                $p->jenisPelanggaran->nama_pelanggaran,
                $p->poin,
                $p->status_verifikasi
            ];
        }
        
        $data[] = [];
        $data[] = ['=== VERIFIKASI PRESTASI ==='];
        $data[] = ['Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis', 'Tingkat', 'Status'];
        
        foreach ($prestasis as $pr) {
            $data[] = [
                $pr->tanggal->format('d/m/Y'),
                $pr->siswa->nis,
                $pr->siswa->nama_siswa,
                $pr->siswa->kelas->nama_kelas ?? '-',
                $pr->jenisPrestasi->nama_prestasi,
                $pr->tingkat,
                $pr->status_verifikasi
            ];
        }
        
        return $this->exportArrayToCSV($data, 'Laporan_Verifikasi');
    }
    
    private function laporanKelasBermasalah($request)
    {
        $kelasData = Kelas::all()->map(function($kelas) {
            $totalPoin = Pelanggaran::whereHas('siswa', function($q) use ($kelas) {
                $q->where('kelas_id', $kelas->kelas_id);
            })->where('status_verifikasi', 'verified')->sum('poin');
            
            $jumlahSiswa = Siswa::where('kelas_id', $kelas->kelas_id)->count();
            $rataPoin = $jumlahSiswa > 0 ? round($totalPoin / $jumlahSiswa, 2) : 0;
            
            return [
                'nama_kelas' => $kelas->nama_kelas,
                'jumlah_siswa' => $jumlahSiswa,
                'total_poin' => $totalPoin,
                'rata_poin' => $rataPoin,
                'jumlah_pelanggaran' => Pelanggaran::whereHas('siswa', function($q) use ($kelas) {
                    $q->where('kelas_id', $kelas->kelas_id);
                })->count(),
                'kategori' => $rataPoin >= 30 ? 'Sangat Bermasalah' : ($rataPoin >= 20 ? 'Bermasalah' : ($rataPoin >= 10 ? 'Perlu Perhatian' : 'Baik'))
            ];
        })->sortByDesc('rata_poin');
        
        return $this->exportToCSV($kelasData, 'Laporan_Kelas_Bermasalah', [
            'Kelas', 'Jumlah Siswa', 'Total Poin', 'Rata-rata Poin', 'Jumlah Pelanggaran', 'Kategori'
        ], function($item) {
            return [
                $item['nama_kelas'],
                $item['jumlah_siswa'],
                $item['total_poin'],
                $item['rata_poin'],
                $item['jumlah_pelanggaran'],
                $item['kategori']
            ];
        });
    }
    
    private function laporanSiswaBermasalah($request)
    {
        $data = Siswa::with('kelas')->get()->map(function($siswa) {
            $totalPoin = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->sum('poin');
            return [
                'nis' => $siswa->nis,
                'nama' => $siswa->nama_siswa,
                'kelas' => $siswa->kelas->nama_kelas ?? '-',
                'total_poin' => $totalPoin,
                'jumlah_pelanggaran' => Pelanggaran::where('siswa_id', $siswa->siswa_id)->count(),
                'kategori' => $totalPoin >= 50 ? 'Sangat Tinggi' : ($totalPoin >= 30 ? 'Tinggi' : ($totalPoin >= 20 ? 'Sedang' : 'Rendah'))
            ];
        })->filter(function($item) {
            return $item['total_poin'] >= 20;
        })->sortByDesc('total_poin');
        
        return $this->exportToCSV($data, 'Laporan_Siswa_Bermasalah', [
            'NIS', 'Nama Siswa', 'Kelas', 'Total Poin', 'Jumlah Pelanggaran', 'Kategori Risiko'
        ], function($item) {
            return [
                $item['nis'],
                $item['nama'],
                $item['kelas'],
                $item['total_poin'],
                $item['jumlah_pelanggaran'],
                $item['kategori']
            ];
        });
    }
    
    private function laporanSiswaBerprestasi($request)
    {
        $data = Siswa::with('kelas')->get()->map(function($siswa) {
            $totalPrestasi = Prestasi::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->count();
            $totalPoin = Prestasi::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->sum('poin');
            return [
                'nis' => $siswa->nis,
                'nama' => $siswa->nama_siswa,
                'kelas' => $siswa->kelas->nama_kelas ?? '-',
                'total_prestasi' => $totalPrestasi,
                'total_poin' => $totalPoin,
                'kategori' => $totalPrestasi >= 5 ? 'Sangat Berprestasi' : ($totalPrestasi >= 3 ? 'Berprestasi' : 'Cukup Berprestasi')
            ];
        })->filter(function($item) {
            return $item['total_prestasi'] > 0;
        })->sortByDesc('total_prestasi');
        
        return $this->exportToCSV($data, 'Laporan_Siswa_Berprestasi', [
            'NIS', 'Nama Siswa', 'Kelas', 'Total Prestasi', 'Total Poin', 'Kategori'
        ], function($item) {
            return [
                $item['nis'],
                $item['nama'],
                $item['kelas'],
                $item['total_prestasi'],
                $item['total_poin'],
                $item['kategori']
            ];
        });
    }
    
    private function laporanRekapSemester($request)
    {
        $tahunAjaran = TahunAjaran::find($request->tahun_ajaran_id);
        if (!$tahunAjaran) {
            return redirect()->back()->with('error', 'Tahun ajaran tidak ditemukan');
        }
        
        $data = [];
        $data[] = ['=== REKAP SEMESTER ==='];
        $data[] = ['Tahun Ajaran', $tahunAjaran->tahun_ajaran];
        $data[] = ['Semester', $tahunAjaran->semester];
        $data[] = [];
        
        $data[] = ['=== STATISTIK UMUM ==='];
        $data[] = ['Total Siswa', Siswa::count()];
        $data[] = ['Total Kelas', Kelas::count()];
        $data[] = [];
        
        $data[] = ['=== PELANGGARAN ==='];
        $totalPelanggaran = Pelanggaran::where('tahun_ajaran_id', $request->tahun_ajaran_id)->count();
        $pelanggaranVerified = Pelanggaran::where('tahun_ajaran_id', $request->tahun_ajaran_id)->where('status_verifikasi', 'verified')->count();
        $totalPoinPelanggaran = Pelanggaran::where('tahun_ajaran_id', $request->tahun_ajaran_id)->where('status_verifikasi', 'verified')->sum('poin');
        
        $data[] = ['Total Pelanggaran', $totalPelanggaran];
        $data[] = ['Pelanggaran Verified', $pelanggaranVerified];
        $data[] = ['Total Poin Pelanggaran', $totalPoinPelanggaran];
        $data[] = [];
        
        $data[] = ['=== PRESTASI ==='];
        $totalPrestasi = Prestasi::where('tahun_ajaran_id', $request->tahun_ajaran_id)->count();
        $prestasiVerified = Prestasi::where('tahun_ajaran_id', $request->tahun_ajaran_id)->where('status_verifikasi', 'verified')->count();
        
        $data[] = ['Total Prestasi', $totalPrestasi];
        $data[] = ['Prestasi Verified', $prestasiVerified];
        $data[] = [];
        
        $data[] = ['=== SANKSI ==='];
        $data[] = ['Total Sanksi', Sanksi::count()];
        $data[] = ['Sanksi Selesai', Sanksi::where('status', 'selesai')->count()];
        $data[] = ['Sanksi Proses', Sanksi::where('status', 'proses')->count()];
        
        return $this->exportArrayToCSV($data, 'Laporan_Rekap_Semester_' . $tahunAjaran->tahun_ajaran);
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
