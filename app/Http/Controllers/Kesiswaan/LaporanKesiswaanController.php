<?php

namespace App\Http\Controllers\Kesiswaan;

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

class LaporanKesiswaanController extends Controller
{
    public function index()
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        $kelas = Kelas::all();
        
        return view('kesiswaan.laporan-kesiswaan', compact('tahunAjarans', 'kelas'));
    }
    
    public function generate(Request $request)
    {
        $type = $request->type;
        
        switch ($type) {
            case 'pelanggaran_lengkap':
                return $this->laporanPelanggaranLengkap($request);
            case 'verifikasi_pelanggaran':
                return $this->laporanVerifikasiPelanggaran($request);
            case 'rekap_poin':
                return $this->laporanRekapPoin($request);
            case 'sanksi_otomatis':
                return $this->laporanSanksiOtomatis($request);
            case 'pelaksanaan_sanksi':
                return $this->laporanPelaksanaanSanksi($request);
            case 'sanksi_selesai':
                return $this->laporanSanksiSelesai($request);
            case 'sanksi_proses':
                return $this->laporanSanksiProses($request);
            case 'prestasi':
                return $this->laporanPrestasi($request);
            case 'per_kelas':
                return $this->laporanPerKelas($request);
            case 'per_siswa':
                return $this->laporanPerSiswa($request);
            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
    }
    
    private function laporanPelanggaranLengkap($request)
    {
        $query = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat']);
        
        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        }
        if ($request->kelas_id) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }
        if ($request->tahun_ajaran_id) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }
        
        $data = $query->get();
        return $this->exportToCSV($data, 'Laporan_Pelanggaran_Lengkap', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Pelanggaran', 'Poin', 'Keterangan', 'Guru Pencatat', 'Status Verifikasi', 'Catatan'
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
                $item->status_verifikasi,
                $item->catatan_verifikasi ?? '-'
            ];
        });
    }
    
    private function laporanVerifikasiPelanggaran($request)
    {
        $query = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat']);
        
        if ($request->status_verifikasi) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }
        
        $data = $query->get();
        return $this->exportToCSV($data, 'Laporan_Verifikasi_Pelanggaran', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Pelanggaran', 'Poin', 'Status Verifikasi', 'Tanggal Verifikasi', 'Catatan'
        ], function($item) {
            return [
                $item->tanggal->format('d/m/Y'),
                $item->siswa->nis,
                $item->siswa->nama_siswa,
                $item->siswa->kelas->nama_kelas ?? '-',
                $item->jenisPelanggaran->nama_pelanggaran,
                $item->poin,
                $item->status_verifikasi,
                $item->tanggal_verifikasi ? $item->tanggal_verifikasi->format('d/m/Y') : '-',
                $item->catatan_verifikasi ?? '-'
            ];
        });
    }
    
    private function laporanRekapPoin($request)
    {
        $query = Siswa::with('kelas');
        
        if ($request->kelas_id) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        $data = $query->get()->map(function($siswa) {
            $totalPoin = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->sum('poin');
            return [
                'nis' => $siswa->nis,
                'nama' => $siswa->nama_siswa,
                'kelas' => $siswa->kelas->nama_kelas ?? '-',
                'total_poin' => $totalPoin,
                'jumlah_pelanggaran' => Pelanggaran::where('siswa_id', $siswa->siswa_id)->where('status_verifikasi', 'verified')->count(),
                'kategori' => $totalPoin >= 50 ? 'Sangat Tinggi' : ($totalPoin >= 30 ? 'Tinggi' : ($totalPoin >= 20 ? 'Sedang' : 'Rendah'))
            ];
        })->sortByDesc('total_poin');
        
        return $this->exportToCSV($data, 'Laporan_Rekap_Poin', [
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
    
    private function laporanSanksiOtomatis($request)
    {
        $data = Sanksi::with(['pelanggaran.siswa.kelas'])->get();
        
        return $this->exportToCSV($data, 'Laporan_Sanksi_Otomatis', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Deskripsi', 'Status', 'Tanggal Mulai', 'Tanggal Selesai'
        ], function($item) {
            return [
                $item->created_at->format('d/m/Y'),
                $item->pelanggaran->siswa->nis,
                $item->pelanggaran->siswa->nama_siswa,
                $item->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->jenis_sanksi,
                $item->deskripsi_sanksi,
                $item->status,
                $item->tanggal_mulai->format('d/m/Y'),
                $item->tanggal_selesai ? $item->tanggal_selesai->format('d/m/Y') : '-'
            ];
        });
    }
    
    private function laporanPelaksanaanSanksi($request)
    {
        $data = PelaksanaanSanksi::with(['sanksi.pelanggaran.siswa.kelas', 'guruPengawas'])->get();
        
        return $this->exportToCSV($data, 'Laporan_Pelaksanaan_Sanksi', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Deskripsi Pelaksanaan', 'Status', 'Guru Pengawas'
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
    
    private function laporanSanksiSelesai($request)
    {
        $data = Sanksi::with(['pelanggaran.siswa.kelas'])
            ->where('status', 'selesai')
            ->get();
        
        return $this->exportToCSV($data, 'Laporan_Sanksi_Selesai', [
            'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Tanggal Mulai', 'Tanggal Selesai', 'Durasi (Hari)'
        ], function($item) {
            $durasi = $item->tanggal_mulai && $item->tanggal_selesai 
                ? $item->tanggal_mulai->diffInDays($item->tanggal_selesai) 
                : '-';
            return [
                $item->pelanggaran->siswa->nis,
                $item->pelanggaran->siswa->nama_siswa,
                $item->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->jenis_sanksi,
                $item->tanggal_mulai->format('d/m/Y'),
                $item->tanggal_selesai ? $item->tanggal_selesai->format('d/m/Y') : '-',
                $durasi
            ];
        });
    }
    
    private function laporanSanksiProses($request)
    {
        $data = Sanksi::with(['pelanggaran.siswa.kelas'])
            ->whereIn('status', ['direncanakan', 'proses'])
            ->get();
        
        return $this->exportToCSV($data, 'Laporan_Sanksi_Proses', [
            'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Status', 'Tanggal Mulai', 'Progress'
        ], function($item) {
            return [
                $item->pelanggaran->siswa->nis,
                $item->pelanggaran->siswa->nama_siswa,
                $item->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->jenis_sanksi,
                $item->status,
                $item->tanggal_mulai->format('d/m/Y'),
                $item->status == 'proses' ? 'Sedang Berjalan' : 'Belum Dimulai'
            ];
        });
    }
    
    private function laporanPrestasi($request)
    {
        $query = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat']);
        
        if ($request->tahun_ajaran_id) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }
        if ($request->kelas_id) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }
        
        $data = $query->get();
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
    
    private function laporanPerKelas($request)
    {
        $kelas = Kelas::find($request->kelas_id);
        if (!$kelas) {
            return redirect()->back()->with('error', 'Kelas tidak ditemukan');
        }
        
        $siswas = Siswa::where('kelas_id', $request->kelas_id)->get();
        
        $data = $siswas->map(function($siswa) {
            $totalPoin = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->sum('poin');
            $totalPrestasi = Prestasi::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->count();
            
            return [
                'nis' => $siswa->nis,
                'nama' => $siswa->nama_siswa,
                'total_pelanggaran' => Pelanggaran::where('siswa_id', $siswa->siswa_id)->count(),
                'total_poin' => $totalPoin,
                'total_prestasi' => $totalPrestasi,
                'status' => $totalPoin >= 20 ? 'Perlu Perhatian' : 'Baik'
            ];
        });
        
        return $this->exportToCSV($data, 'Laporan_Per_Kelas_' . $kelas->nama_kelas, [
            'NIS', 'Nama Siswa', 'Total Pelanggaran', 'Total Poin', 'Total Prestasi', 'Status'
        ], function($item) {
            return [
                $item['nis'],
                $item['nama'],
                $item['total_pelanggaran'],
                $item['total_poin'],
                $item['total_prestasi'],
                $item['status']
            ];
        });
    }
    
    private function laporanPerSiswa($request)
    {
        $siswa = Siswa::find($request->siswa_id);
        if (!$siswa) {
            return redirect()->back()->with('error', 'Siswa tidak ditemukan');
        }
        
        $pelanggarans = Pelanggaran::where('siswa_id', $siswa->siswa_id)
            ->with(['jenisPelanggaran', 'guruPencatat'])
            ->get();
        
        $prestasis = Prestasi::where('siswa_id', $siswa->siswa_id)
            ->with(['jenisPrestasi'])
            ->get();
        
        $data = [];
        $data[] = ['=== DATA SISWA ==='];
        $data[] = ['NIS', $siswa->nis];
        $data[] = ['Nama', $siswa->nama_siswa];
        $data[] = ['Kelas', $siswa->kelas->nama_kelas ?? '-'];
        $data[] = [];
        $data[] = ['=== RIWAYAT PELANGGARAN ==='];
        $data[] = ['Tanggal', 'Jenis Pelanggaran', 'Poin', 'Keterangan', 'Status'];
        
        foreach ($pelanggarans as $p) {
            $data[] = [
                $p->tanggal->format('d/m/Y'),
                $p->jenisPelanggaran->nama_pelanggaran,
                $p->poin,
                $p->keterangan,
                $p->status_verifikasi
            ];
        }
        
        $data[] = [];
        $data[] = ['=== RIWAYAT PRESTASI ==='];
        $data[] = ['Tanggal', 'Jenis Prestasi', 'Tingkat', 'Poin', 'Penghargaan'];
        
        foreach ($prestasis as $pr) {
            $data[] = [
                $pr->tanggal->format('d/m/Y'),
                $pr->jenisPrestasi->nama_prestasi,
                $pr->tingkat,
                $pr->poin,
                $pr->penghargaan
            ];
        }
        
        return $this->exportArrayToCSV($data, 'Laporan_Siswa_' . $siswa->nis);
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
