<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Sanksi;
use App\Models\BimbinganKonseling;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orangtua = \App\Models\Orangtua::with('siswa')->where('user_id', $user->user_id)->first();
        
        if (!$orangtua || !$orangtua->siswa) {
            return view('ortu.laporan-ortu', [
                'error' => 'Data anak tidak ditemukan. Silakan hubungi admin untuk mengatur koneksi dengan data anak Anda.',
                'anak' => null,
                'tahunAjarans' => []
            ]);
        }
        
        $anak = $orangtua->siswa;
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        return view('ortu.laporan-ortu', compact('anak', 'tahunAjarans'));
    }
    
    public function generate(Request $request)
    {
        $user = Auth::user();
        $orangtua = \App\Models\Orangtua::with('siswa.kelas')->where('user_id', $user->user_id)->first();
        
        if (!$orangtua || !$orangtua->siswa) {
            return back()->with('error', 'Data anak tidak ditemukan.');
        }
        
        $anak = $orangtua->siswa;
        $type = $request->type;
        
        switch ($type) {
            case 'pelanggaran':
                return $this->laporanPelanggaran($request, $anak);
            case 'prestasi':
                return $this->laporanPrestasi($request, $anak);
            case 'sanksi':
                return $this->laporanSanksi($request, $anak);
            case 'bimbingan':
                return $this->laporanBimbingan($request, $anak);
            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
    }
    
    private function laporanPelanggaran($request, $anak)
    {
        $query = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat'])
            ->where('siswa_id', $anak->siswa_id);
        
        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        }
        if ($request->tahun_ajaran_id) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }
        
        $data = $query->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data pelanggaran untuk di-export.');
        }
        return $this->exportToCSV($data, 'Laporan_Pelanggaran_' . $anak->nama_siswa, [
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
    
    private function laporanPrestasi($request, $anak)
    {
        $query = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat'])
            ->where('siswa_id', $anak->siswa_id);
        
        if ($request->tahun_ajaran_id) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }
        
        $data = $query->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data prestasi untuk di-export.');
        }
        return $this->exportToCSV($data, 'Laporan_Prestasi_' . $anak->nama_siswa, [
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
    
    private function laporanSanksi($request, $anak)
    {
        $data = Sanksi::with(['pelanggaran.siswa.kelas'])
            ->whereHas('pelanggaran', function($q) use ($anak) {
                $q->where('siswa_id', $anak->siswa_id);
            })
            ->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data sanksi untuk di-export.');
        }
        
        return $this->exportToCSV($data, 'Laporan_Sanksi_' . $anak->nama_siswa, [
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
    
    private function laporanBimbingan($request, $anak)
    {
        $data = BimbinganKonseling::with(['siswa.kelas', 'guruKonselor'])
            ->where('siswa_id', $anak->siswa_id)
            ->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data bimbingan untuk di-export.');
        }
        
        return $this->exportToCSV($data, 'Laporan_Bimbingan_' . $anak->nama_siswa, [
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
}