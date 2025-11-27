<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Sanksi;
use App\Models\PelaksanaanSanksi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanGuruController extends Controller
{
    public function index()
    {
        return view('guru.laporan-guru');
    }
    
    public function generate(Request $request)
    {
        $type = $request->type;
        
        switch ($type) {
            case 'pelanggaran_saya':
                return $this->laporanPelanggaranSaya($request);
            case 'verifikasi_pelanggaran':
                return $this->laporanVerifikasiPelanggaran($request);
            case 'tindak_lanjut_sanksi':
                return $this->laporanTindakLanjutSanksi($request);
            case 'poin_siswa':
                return $this->laporanPoinSiswa($request);
            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
    }
    
    private function laporanPelanggaranSaya($request)
    {
        $guruId = Auth::user()->guru_id;
        
        $query = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran'])
            ->where('guru_pencatat', $guruId);
        
        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        }
        
        $data = $query->orderBy('tanggal', 'desc')->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data pelanggaran untuk di-export.');
        }
        
        return $this->exportToCSV($data, 'Laporan_Pelanggaran_Saya', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Pelanggaran', 'Poin', 'Keterangan', 'Status Verifikasi', 'Catatan Verifikasi'
        ], function($item) {
            return [
                $item->tanggal->format('d/m/Y'),
                $item->siswa->nis,
                $item->siswa->nama_siswa,
                $item->siswa->kelas->nama_kelas ?? '-',
                $item->jenisPelanggaran->nama_pelanggaran,
                $item->poin,
                $item->keterangan,
                $item->status_verifikasi,
                $item->catatan_verifikasi ?? '-'
            ];
        });
    }
    
    private function laporanVerifikasiPelanggaran($request)
    {
        $guruId = Auth::user()->guru_id;
        
        $query = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran'])
            ->where('guru_pencatat', $guruId);
        
        if ($request->status_verifikasi) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }
        
        $data = $query->orderBy('tanggal', 'desc')->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data verifikasi untuk di-export.');
        }
        
        // Group by status
        $pending = $data->where('status_verifikasi', 'pending')->count();
        $verified = $data->where('status_verifikasi', 'verified')->count();
        $rejected = $data->where('status_verifikasi', 'rejected')->count();
        
        $exportData = [];
        $exportData[] = ['=== RINGKASAN STATUS VERIFIKASI ==='];
        $exportData[] = ['Status', 'Jumlah'];
        $exportData[] = ['Pending', $pending];
        $exportData[] = ['Verified', $verified];
        $exportData[] = ['Rejected', $rejected];
        $exportData[] = ['Total', $data->count()];
        $exportData[] = [];
        
        $exportData[] = ['=== DETAIL PELANGGARAN ==='];
        $exportData[] = ['Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Pelanggaran', 'Poin', 'Status', 'Tanggal Verifikasi', 'Catatan'];
        
        foreach ($data as $item) {
            $exportData[] = [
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
        }
        
        return $this->exportArrayToCSV($exportData, 'Laporan_Verifikasi_Pelanggaran');
    }
    
    private function laporanTindakLanjutSanksi($request)
    {
        $guruId = Auth::user()->guru_id;
        
        // Ambil siswa dari pelanggaran yang dibuat guru ini
        $siswaIds = Pelanggaran::where('guru_pencatat', $guruId)
            ->distinct()
            ->pluck('siswa_id');
        
        // Ambil sanksi dari siswa tersebut
        $sanksiIds = Sanksi::whereHas('pelanggaran', function($q) use ($siswaIds) {
            $q->whereIn('siswa_id', $siswaIds);
        })->pluck('sanksi_id');
        
        $data = PelaksanaanSanksi::with(['sanksi.pelanggaran.siswa.kelas', 'guruPengawas'])
            ->whereIn('sanksi_id', $sanksiIds)
            ->orderBy('tanggal_pelaksanaan', 'desc')
            ->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data tindak lanjut sanksi untuk di-export.');
        }
        
        return $this->exportToCSV($data, 'Laporan_Tindak_Lanjut_Sanksi', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Deskripsi', 'Status', 'Guru BK', 'Catatan'
        ], function($item) {
            return [
                $item->tanggal_pelaksanaan->format('d/m/Y'),
                $item->sanksi->pelanggaran->siswa->nis,
                $item->sanksi->pelanggaran->siswa->nama_siswa,
                $item->sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->sanksi->jenis_sanksi,
                $item->deskripsi_pelaksanaan,
                $item->status,
                $item->guruPengawas->nama_guru ?? '-',
                $item->catatan ?? '-'
            ];
        });
    }
    
    private function laporanPoinSiswa($request)
    {
        if (!$request->siswa_id) {
            return redirect()->back()->with('error', 'Pilih siswa terlebih dahulu');
        }
        
        $siswa = Siswa::with('kelas')->find($request->siswa_id);
        if (!$siswa) {
            return redirect()->back()->with('error', 'Siswa tidak ditemukan');
        }
        
        $guruId = Auth::user()->guru_id;
        
        // Pelanggaran yang dibuat oleh guru ini untuk siswa tersebut
        $pelanggarans = Pelanggaran::with(['jenisPelanggaran'])
            ->where('siswa_id', $siswa->siswa_id)
            ->where('guru_pencatat', $guruId)
            ->orderBy('tanggal', 'desc')
            ->get();
        
        if ($pelanggarans->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data pelanggaran siswa untuk di-export.');
        }
        
        $totalPoin = $pelanggarans->where('status_verifikasi', 'verified')->sum('poin');
        
        $exportData = [];
        $exportData[] = ['=== DATA SISWA ==='];
        $exportData[] = ['NIS', $siswa->nis];
        $exportData[] = ['Nama', $siswa->nama_siswa];
        $exportData[] = ['Kelas', $siswa->kelas->nama_kelas ?? '-'];
        $exportData[] = ['Total Poin (Verified)', $totalPoin];
        $exportData[] = [];
        
        $exportData[] = ['=== RIWAYAT PELANGGARAN (Yang Saya Catat) ==='];
        $exportData[] = ['Tanggal', 'Jenis Pelanggaran', 'Poin', 'Keterangan', 'Status', 'Catatan Verifikasi'];
        
        foreach ($pelanggarans as $p) {
            $exportData[] = [
                $p->tanggal->format('d/m/Y'),
                $p->jenisPelanggaran->nama_pelanggaran,
                $p->poin,
                $p->keterangan,
                $p->status_verifikasi,
                $p->catatan_verifikasi ?? '-'
            ];
        }
        
        $exportData[] = [];
        $exportData[] = ['=== RINGKASAN ==='];
        $exportData[] = ['Total Pelanggaran', $pelanggarans->count()];
        $exportData[] = ['Verified', $pelanggarans->where('status_verifikasi', 'verified')->count()];
        $exportData[] = ['Pending', $pelanggarans->where('status_verifikasi', 'pending')->count()];
        $exportData[] = ['Rejected', $pelanggarans->where('status_verifikasi', 'rejected')->count()];
        
        return $this->exportArrayToCSV($exportData, 'Laporan_Poin_Siswa_' . $siswa->nis);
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
