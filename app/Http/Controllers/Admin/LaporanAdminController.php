<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\PelaksanaanSanksi;
use App\Models\BimbinganKonseling;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\User;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanAdminController extends Controller
{
    public function index()
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        $kelas = Kelas::all();
        
        return view('admin.laporan-admin', compact('tahunAjarans', 'kelas'));
    }
    
    public function generate(Request $request)
    {
        $type = $request->type;
        
        switch ($type) {
            case 'pelanggaran':
                return $this->laporanPelanggaran($request);
            case 'rekap_poin':
                return $this->laporanRekapPoin($request);
            case 'sanksi':
                return $this->laporanSanksi($request);
            case 'pelaksanaan_sanksi':
                return $this->laporanPelaksanaanSanksi($request);
            case 'prestasi':
                return $this->laporanPrestasi($request);
            case 'bimbingan':
                return $this->laporanBimbingan($request);
            case 'siswa_berisiko':
                return $this->laporanSiswaBerisiko($request);
            case 'statistik':
                return $this->laporanStatistik($request);
            case 'rekap_siswa_guru':
                return $this->laporanRekapSiswaGuru($request);
            case 'rekap_user':
                return $this->laporanRekapUser($request);
            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
    }
    
    private function laporanPelanggaran($request)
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
        return $this->exportToCSV($data, 'Laporan_Pelanggaran', [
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
    
    private function laporanRekapPoin($request)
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
                'jumlah_pelanggaran' => Pelanggaran::where('siswa_id', $siswa->siswa_id)->count()
            ];
        })->sortByDesc('total_poin');
        
        return $this->exportToCSV($data, 'Laporan_Rekap_Poin', [
            'NIS', 'Nama Siswa', 'Kelas', 'Total Poin', 'Jumlah Pelanggaran'
        ], function($item) {
            return [
                $item['nis'],
                $item['nama'],
                $item['kelas'],
                $item['total_poin'],
                $item['jumlah_pelanggaran']
            ];
        });
    }
    
    private function laporanSanksi($request)
    {
        $query = Sanksi::with(['pelanggaran.siswa.kelas']);
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $data = $query->get();
        return $this->exportToCSV($data, 'Laporan_Sanksi', [
            'Tanggal', 'Siswa', 'Kelas', 'Jenis Sanksi', 'Status', 'Tanggal Mulai', 'Tanggal Selesai'
        ], function($item) {
            return [
                $item->created_at->format('d/m/Y'),
                $item->pelanggaran->siswa->nama_siswa,
                $item->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->jenis_sanksi,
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
            'Tanggal', 'Siswa', 'Kelas', 'Jenis Sanksi', 'Deskripsi', 'Status', 'Guru Pengawas'
        ], function($item) {
            return [
                $item->tanggal_pelaksanaan->format('d/m/Y'),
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
        
        $data = $query->get();
        return $this->exportToCSV($data, 'Laporan_Prestasi', [
            'Tanggal', 'Siswa', 'Kelas', 'Jenis Prestasi', 'Tingkat', 'Poin', 'Penghargaan', 'Status'
        ], function($item) {
            return [
                $item->tanggal->format('d/m/Y'),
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
    
    private function laporanBimbingan($request)
    {
        $data = BimbinganKonseling::with(['siswa.kelas', 'guruKonselor'])->get();
        
        return $this->exportToCSV($data, 'Laporan_Bimbingan_Konseling', [
            'Tanggal', 'Siswa', 'Kelas', 'Jenis Layanan', 'Topik', 'Keluhan', 'Solusi', 'Status', 'Guru BK'
        ], function($item) {
            return [
                $item->tanggal_konseling->format('d/m/Y'),
                $item->siswa->nama_siswa,
                $item->siswa->kelas->nama_kelas ?? '-',
                $item->jenis_layanan,
                $item->topik,
                $item->keluhan_masalah,
                $item->tindakan_solusi,
                $item->status,
                $item->guruKonselor->nama_guru ?? '-'
            ];
        });
    }
    
    private function laporanSiswaBerisiko($request)
    {
        $data = Siswa::with('kelas')->get()->map(function($siswa) {
            $totalPoin = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->sum('poin');
            return [
                'siswa' => $siswa,
                'total_poin' => $totalPoin
            ];
        })->filter(function($item) {
            return $item['total_poin'] >= 20; // Berisiko jika poin >= 20
        })->sortByDesc('total_poin');
        
        return $this->exportToCSV($data, 'Laporan_Siswa_Berisiko', [
            'NIS', 'Nama Siswa', 'Kelas', 'Total Poin', 'Kategori Risiko'
        ], function($item) {
            $kategori = $item['total_poin'] >= 50 ? 'Sangat Tinggi' : ($item['total_poin'] >= 30 ? 'Tinggi' : 'Sedang');
            return [
                $item['siswa']->nis,
                $item['siswa']->nama_siswa,
                $item['siswa']->kelas->nama_kelas ?? '-',
                $item['total_poin'],
                $kategori
            ];
        });
    }
    
    private function laporanStatistik($request)
    {
        $data = [
            ['Kategori', 'Jumlah'],
            ['Total Siswa', Siswa::count()],
            ['Total Guru', Guru::count()],
            ['Total Pelanggaran', Pelanggaran::count()],
            ['Pelanggaran Verified', Pelanggaran::where('status_verifikasi', 'verified')->count()],
            ['Total Prestasi', Prestasi::count()],
            ['Prestasi Verified', Prestasi::where('status_verifikasi', 'verified')->count()],
            ['Total Sanksi', Sanksi::count()],
            ['Sanksi Selesai', Sanksi::where('status', 'selesai')->count()],
            ['Total Bimbingan BK', BimbinganKonseling::count()],
            ['Total Kelas', Kelas::count()],
            ['Total User Aktif', User::where('is_active', true)->count()]
        ];
        
        return $this->exportArrayToCSV($data, 'Laporan_Statistik');
    }
    
    private function laporanRekapSiswaGuru($request)
    {
        $siswas = Siswa::with('kelas')->get();
        $gurus = Guru::all();
        
        $data = [];
        $data[] = ['=== DATA SISWA ==='];
        $data[] = ['NIS', 'NISN', 'Nama', 'Kelas', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir'];
        foreach ($siswas as $siswa) {
            $data[] = [
                $siswa->nis,
                $siswa->nisn,
                $siswa->nama_siswa,
                $siswa->kelas->nama_kelas ?? '-',
                $siswa->jenis_kelamin,
                $siswa->tempat_lahir,
                $siswa->tanggal_lahir
            ];
        }
        
        $data[] = [];
        $data[] = ['=== DATA GURU ==='];
        $data[] = ['NIP', 'Nama', 'Bidang Studi', 'Email', 'No Telp', 'Status'];
        foreach ($gurus as $guru) {
            $data[] = [
                $guru->nip,
                $guru->nama_guru,
                $guru->bidang_studi,
                $guru->email,
                $guru->no_telp,
                $guru->status
            ];
        }
        
        return $this->exportArrayToCSV($data, 'Laporan_Rekap_Siswa_Guru');
    }
    
    private function laporanRekapUser($request)
    {
        $users = User::all();
        
        return $this->exportToCSV($users, 'Laporan_Rekap_User', [
            'Username', 'Nama Lengkap', 'Level', 'Status', 'Last Login'
        ], function($item) {
            return [
                $item->username,
                $item->nama_lengkap,
                $item->level,
                $item->is_active ? 'Aktif' : 'Nonaktif',
                $item->last_login ? $item->last_login->format('d/m/Y H:i') : '-'
            ];
        });
    }
    
    private function exportToCSV($data, $filename, $headers, $callback)
    {
        $filename = $filename . '_' . date('Y-m-d_H-i-s') . '.csv';
        
        $output = fopen('php://output', 'w');
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // UTF-8 BOM untuk Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header dengan delimiter semicolon (lebih baik untuk Excel Indonesia)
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
        
        // UTF-8 BOM untuk Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        foreach ($data as $row) {
            fputcsv($output, $row, ';');
        }
        
        fclose($output);
        exit;
    }
}
