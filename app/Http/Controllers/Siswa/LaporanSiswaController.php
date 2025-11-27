<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\BimbinganKonseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanSiswaController extends Controller
{
    public function index()
    {
        return view('siswa.laporan-siswa');
    }
    
    public function generate(Request $request)
    {
        $type = $request->type;
        
        switch ($type) {
            case 'pelanggaran_pribadi':
                return $this->laporanPelanggaranPribadi($request);
            case 'prestasi_pribadi':
                return $this->laporanPrestasiPribadi($request);
            case 'sanksi_pribadi':
                return $this->laporanSanksiPribadi($request);
            case 'pembinaan':
                return $this->laporanPembinaan($request);
            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
    }
    
    private function getSiswa()
    {
        return Auth::user()->siswa;
    }
    
    private function laporanPelanggaranPribadi($request)
    {
        $siswa = $this->getSiswa();
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan. Silakan hubungi admin.');
        }
        
        $pelanggarans = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat'])
            ->where('siswa_id', $siswa->siswa_id)
            ->orderBy('tanggal', 'desc')
            ->get();
        
        if ($pelanggarans->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data pelanggaran untuk di-export.');
        }
        
        $totalPoin = $pelanggarans->where('status_verifikasi', 'verified')->sum('poin');
        
        $exportData = [];
        $exportData[] = ['=== LAPORAN PELANGGARAN PRIBADI ==='];
        $exportData[] = ['NIS', $siswa->nis];
        $exportData[] = ['Nama', $siswa->nama_siswa];
        $exportData[] = ['Kelas', $siswa->kelas->nama_kelas ?? '-'];
        $exportData[] = ['Total Poin (Verified)', $totalPoin];
        $exportData[] = [];
        
        $exportData[] = ['=== RIWAYAT PELANGGARAN ==='];
        $exportData[] = ['Tanggal', 'Jenis Pelanggaran', 'Poin', 'Keterangan', 'Guru Pencatat', 'Status'];
        
        foreach ($pelanggarans as $p) {
            $exportData[] = [
                $p->tanggal->format('d/m/Y'),
                $p->jenisPelanggaran->nama_pelanggaran,
                $p->poin,
                $p->keterangan,
                $p->guruPencatat->nama_guru,
                $p->status_verifikasi
            ];
        }
        
        $exportData[] = [];
        $exportData[] = ['=== RINGKASAN ==='];
        $exportData[] = ['Total Pelanggaran', $pelanggarans->count()];
        $exportData[] = ['Verified', $pelanggarans->where('status_verifikasi', 'verified')->count()];
        $exportData[] = ['Pending', $pelanggarans->where('status_verifikasi', 'pending')->count()];
        $exportData[] = ['Rejected', $pelanggarans->where('status_verifikasi', 'rejected')->count()];
        
        return $this->exportArrayToCSV($exportData, 'Laporan_Pelanggaran_' . $siswa->nis);
    }
    
    private function laporanPrestasiPribadi($request)
    {
        $siswa = $this->getSiswa();
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan. Silakan hubungi admin.');
        }
        
        $prestasis = Prestasi::with(['jenisPrestasi', 'guruPencatat'])
            ->where('siswa_id', $siswa->siswa_id)
            ->orderBy('tanggal', 'desc')
            ->get();
        
        if ($prestasis->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data prestasi untuk di-export.');
        }
        
        $totalPoin = $prestasis->where('status_verifikasi', 'verified')->sum('poin');
        
        $exportData = [];
        $exportData[] = ['=== LAPORAN PRESTASI PRIBADI ==='];
        $exportData[] = ['NIS', $siswa->nis];
        $exportData[] = ['Nama', $siswa->nama_siswa];
        $exportData[] = ['Kelas', $siswa->kelas->nama_kelas ?? '-'];
        $exportData[] = ['Total Poin Prestasi', $totalPoin];
        $exportData[] = [];
        
        $exportData[] = ['=== RIWAYAT PRESTASI ==='];
        $exportData[] = ['Tanggal', 'Jenis Prestasi', 'Tingkat', 'Poin', 'Penghargaan', 'Guru Pencatat', 'Status'];
        
        foreach ($prestasis as $pr) {
            $exportData[] = [
                $pr->tanggal->format('d/m/Y'),
                $pr->jenisPrestasi->nama_prestasi,
                $pr->tingkat,
                $pr->poin,
                $pr->penghargaan,
                $pr->guruPencatat->nama_guru,
                $pr->status_verifikasi
            ];
        }
        
        $exportData[] = [];
        $exportData[] = ['=== RINGKASAN ==='];
        $exportData[] = ['Total Prestasi', $prestasis->count()];
        $exportData[] = ['Verified', $prestasis->where('status_verifikasi', 'verified')->count()];
        $exportData[] = ['Pending', $prestasis->where('status_verifikasi', 'pending')->count()];
        
        return $this->exportArrayToCSV($exportData, 'Laporan_Prestasi_' . $siswa->nis);
    }
    
    private function laporanSanksiPribadi($request)
    {
        $siswa = $this->getSiswa();
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan. Silakan hubungi admin.');
        }
        
        $sanksis = Sanksi::with(['pelanggaran'])
            ->whereHas('pelanggaran', function($q) use ($siswa) {
                $q->where('siswa_id', $siswa->siswa_id);
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        if ($sanksis->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data sanksi untuk di-export.');
        }
        
        $exportData = [];
        $exportData[] = ['=== RIWAYAT SANKSI PRIBADI ==='];
        $exportData[] = ['NIS', $siswa->nis];
        $exportData[] = ['Nama', $siswa->nama_siswa];
        $exportData[] = ['Kelas', $siswa->kelas->nama_kelas ?? '-'];
        $exportData[] = [];
        
        $exportData[] = ['=== DETAIL SANKSI ==='];
        $exportData[] = ['Tanggal', 'Jenis Sanksi', 'Deskripsi', 'Status', 'Tanggal Mulai', 'Tanggal Selesai'];
        
        foreach ($sanksis as $s) {
            $exportData[] = [
                $s->created_at->format('d/m/Y'),
                $s->jenis_sanksi,
                $s->deskripsi_sanksi,
                $s->status,
                $s->tanggal_mulai->format('d/m/Y'),
                $s->tanggal_selesai ? $s->tanggal_selesai->format('d/m/Y') : '-'
            ];
        }
        
        $exportData[] = [];
        $exportData[] = ['=== RINGKASAN ==='];
        $exportData[] = ['Total Sanksi', $sanksis->count()];
        $exportData[] = ['Selesai', $sanksis->where('status', 'selesai')->count()];
        $exportData[] = ['Proses', $sanksis->where('status', 'proses')->count()];
        $exportData[] = ['Direncanakan', $sanksis->where('status', 'direncanakan')->count()];
        
        return $this->exportArrayToCSV($exportData, 'Laporan_Sanksi_' . $siswa->nis);
    }
    
    private function laporanPembinaan($request)
    {
        $siswa = $this->getSiswa();
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan. Silakan hubungi admin.');
        }
        
        $bimbingans = BimbinganKonseling::with(['guruKonselor'])
            ->where('siswa_id', $siswa->siswa_id)
            ->orderBy('tanggal_konseling', 'desc')
            ->get();
        
        if ($bimbingans->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data pembinaan untuk di-export.');
        }
        
        $exportData = [];
        $exportData[] = ['=== RIWAYAT PEMBINAAN (BK) ==='];
        $exportData[] = ['NIS', $siswa->nis];
        $exportData[] = ['Nama', $siswa->nama_siswa];
        $exportData[] = ['Kelas', $siswa->kelas->nama_kelas ?? '-'];
        $exportData[] = [];
        
        $exportData[] = ['=== DETAIL BIMBINGAN KONSELING ==='];
        $exportData[] = ['Tanggal', 'Jenis Layanan', 'Topik', 'Keluhan', 'Solusi', 'Status', 'Guru BK', 'Tindak Lanjut'];
        
        foreach ($bimbingans as $b) {
            $exportData[] = [
                $b->tanggal_konseling->format('d/m/Y'),
                $b->jenis_layanan,
                $b->topik,
                $b->keluhan_masalah,
                $b->tindakan_solusi,
                $b->status,
                $b->guruKonselor->nama_guru ?? '-',
                $b->tindak_lanjut ?? '-'
            ];
        }
        
        $exportData[] = [];
        $exportData[] = ['=== RINGKASAN ==='];
        $exportData[] = ['Total Bimbingan', $bimbingans->count()];
        $exportData[] = ['Selesai', $bimbingans->where('status', 'selesai')->count()];
        $exportData[] = ['Proses', $bimbingans->where('status', 'proses')->count()];
        
        return $this->exportArrayToCSV($exportData, 'Laporan_Pembinaan_' . $siswa->nis);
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
