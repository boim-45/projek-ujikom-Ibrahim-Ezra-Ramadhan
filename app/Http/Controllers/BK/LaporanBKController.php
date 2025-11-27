<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\PelaksanaanSanksi;
use App\Models\BimbinganKonseling;
use App\Models\Sanksi;
use App\Models\Siswa;
use App\Models\Pelanggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanBKController extends Controller
{
    public function index()
    {
        return view('bk.laporan-bk');
    }
    
    public function generate(Request $request)
    {
        $type = $request->type;
        
        switch ($type) {
            case 'pelaksanaan_sanksi':
                return $this->laporanPelaksanaanSanksi($request);
            case 'tindak_lanjut':
                return $this->laporanTindakLanjut($request);
            case 'siswa_dibina':
                return $this->laporanSiswaDibina($request);
            case 'bimbingan':
                return $this->laporanBimbingan($request);
            case 'perkembangan_perilaku':
                return $this->laporanPerkembanganPerilaku($request);
            case 'kasus_berat':
                return $this->laporanKasusBerat($request);
            case 'rekap_bulanan':
                return $this->laporanRekapBulanan($request);
            case 'rekap_mingguan':
                return $this->laporanRekapMingguan($request);
            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
    }
    
    private function laporanPelaksanaanSanksi($request)
    {
        $guruId = Auth::user()->guru_id;
        
        $query = PelaksanaanSanksi::with(['sanksi.pelanggaran.siswa.kelas'])
            ->where('guru_pengawas', $guruId);
        
        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $query->whereBetween('tanggal_pelaksanaan', [$request->tanggal_dari, $request->tanggal_sampai]);
        }
        
        $data = $query->orderBy('tanggal_pelaksanaan', 'desc')->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data pelaksanaan sanksi untuk di-export.');
        }
        
        return $this->exportToCSV($data, 'Laporan_Pelaksanaan_Sanksi_BK', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Deskripsi Pelaksanaan', 'Status', 'Catatan'
        ], function($item) {
            return [
                $item->tanggal_pelaksanaan->format('d/m/Y'),
                $item->sanksi->pelanggaran->siswa->nis,
                $item->sanksi->pelanggaran->siswa->nama_siswa,
                $item->sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->sanksi->jenis_sanksi,
                $item->deskripsi_pelaksanaan,
                $item->status,
                $item->catatan ?? '-'
            ];
        });
    }
    
    private function laporanTindakLanjut($request)
    {
        $guruId = Auth::user()->guru_id;
        
        $data = PelaksanaanSanksi::with(['sanksi.pelanggaran.siswa.kelas'])
            ->where('guru_pengawas', $guruId)
            ->where('status', 'selesai')
            ->orderBy('tanggal_pelaksanaan', 'desc')
            ->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data tindak lanjut untuk di-export.');
        }
        
        return $this->exportToCSV($data, 'Laporan_Tindak_Lanjut_Sanksi', [
            'Tanggal Selesai', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Hasil', 'Rekomendasi', 'Tindak Lanjut'
        ], function($item) {
            return [
                $item->tanggal_pelaksanaan->format('d/m/Y'),
                $item->sanksi->pelanggaran->siswa->nis,
                $item->sanksi->pelanggaran->siswa->nama_siswa,
                $item->sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-',
                $item->sanksi->jenis_sanksi,
                $item->status,
                $item->catatan ?? '-',
                'Monitoring Lanjutan'
            ];
        });
    }
    
    private function laporanSiswaDibina($request)
    {
        $guruId = Auth::user()->guru_id;
        
        // Siswa yang sedang menjalani sanksi dengan BK sebagai pengawas
        $siswaIds = PelaksanaanSanksi::where('guru_pengawas', $guruId)
            ->whereIn('status', ['proses', 'pending'])
            ->pluck('sanksi_id');
        
        $sanksis = Sanksi::with(['pelanggaran.siswa.kelas'])
            ->whereIn('sanksi_id', $siswaIds)
            ->get();
        
        $data = $sanksis->map(function($sanksi) use ($guruId) {
            $siswa = $sanksi->pelanggaran->siswa;
            $totalPoin = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->sum('poin');
            
            $jumlahBimbingan = BimbinganKonseling::where('siswa_id', $siswa->siswa_id)
                ->where('guru_konselor_id', $guruId)
                ->count();
            
            return [
                'nis' => $siswa->nis,
                'nama' => $siswa->nama_siswa,
                'kelas' => $siswa->kelas->nama_kelas ?? '-',
                'jenis_sanksi' => $sanksi->jenis_sanksi,
                'total_poin' => $totalPoin,
                'jumlah_bimbingan' => $jumlahBimbingan,
                'status' => $sanksi->status,
                'tanggal_mulai' => $sanksi->tanggal_mulai->format('d/m/Y')
            ];
        });
        
        return $this->exportToCSV($data, 'Laporan_Siswa_Dibina', [
            'NIS', 'Nama Siswa', 'Kelas', 'Jenis Sanksi', 'Total Poin', 'Jumlah Bimbingan', 'Status', 'Tanggal Mulai'
        ], function($item) {
            return [
                $item['nis'],
                $item['nama'],
                $item['kelas'],
                $item['jenis_sanksi'],
                $item['total_poin'],
                $item['jumlah_bimbingan'],
                $item['status'],
                $item['tanggal_mulai']
            ];
        });
    }
    
    private function laporanBimbingan($request)
    {
        $guruId = Auth::user()->guru_id;
        
        $query = BimbinganKonseling::with(['siswa.kelas'])
            ->where('guru_konselor', $guruId);
        
        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $query->whereBetween('tanggal_konseling', [$request->tanggal_dari, $request->tanggal_sampai]);
        }
        
        $data = $query->orderBy('tanggal_konseling', 'desc')->get();
        
        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data bimbingan untuk di-export.');
        }
        
        return $this->exportToCSV($data, 'Laporan_Bimbingan_Konseling', [
            'Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Layanan', 'Topik', 'Keluhan', 'Solusi', 'Status', 'Tindak Lanjut'
        ], function($item) {
            return [
                $item->tanggal_konseling->format('d/m/Y'),
                $item->siswa->nis,
                $item->siswa->nama_siswa,
                $item->siswa->kelas->nama_kelas ?? '-',
                $item->jenis_layanan,
                $item->topik,
                $item->keluhan_masalah,
                $item->tindakan_solusi,
                $item->status,
                $item->tindak_lanjut ?? '-'
            ];
        });
    }
    
    private function laporanPerkembanganPerilaku($request)
    {
        $guruId = Auth::user()->guru_id;
        
        // Ambil siswa yang pernah dibimbing
        $siswaIds = BimbinganKonseling::where('guru_konselor', $guruId)
            ->distinct()
            ->pluck('siswa_id');
        
        $data = Siswa::with('kelas')
            ->whereIn('siswa_id', $siswaIds)
            ->get()
            ->map(function($siswa) use ($guruId) {
                $pelanggaranAwal = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                    ->where('status_verifikasi', 'verified')
                    ->whereBetween('tanggal', [Carbon::now()->subMonths(3), Carbon::now()->subMonths(2)])
                    ->count();
                
                $pelanggaranAkhir = Pelanggaran::where('siswa_id', $siswa->siswa_id)
                    ->where('status_verifikasi', 'verified')
                    ->whereBetween('tanggal', [Carbon::now()->subMonth(), Carbon::now()])
                    ->count();
                
                $perkembangan = $pelanggaranAwal - $pelanggaranAkhir;
                $status = $perkembangan > 0 ? 'Membaik' : ($perkembangan < 0 ? 'Menurun' : 'Stabil');
                
                $jumlahBimbingan = BimbinganKonseling::where('siswa_id', $siswa->siswa_id)
                    ->where('guru_konselor', $guruId)
                    ->count();
                
                return [
                    'nis' => $siswa->nis,
                    'nama' => $siswa->nama_siswa,
                    'kelas' => $siswa->kelas->nama_kelas ?? '-',
                    'pelanggaran_awal' => $pelanggaranAwal,
                    'pelanggaran_akhir' => $pelanggaranAkhir,
                    'perkembangan' => $perkembangan,
                    'status' => $status,
                    'jumlah_bimbingan' => $jumlahBimbingan
                ];
            });
        
        return $this->exportToCSV($data, 'Laporan_Perkembangan_Perilaku', [
            'NIS', 'Nama Siswa', 'Kelas', 'Pelanggaran Awal', 'Pelanggaran Akhir', 'Selisih', 'Status', 'Jumlah Bimbingan'
        ], function($item) {
            return [
                $item['nis'],
                $item['nama'],
                $item['kelas'],
                $item['pelanggaran_awal'],
                $item['pelanggaran_akhir'],
                $item['perkembangan'],
                $item['status'],
                $item['jumlah_bimbingan']
            ];
        });
    }
    
    private function laporanKasusBerat($request)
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
                'jumlah_bimbingan' => BimbinganKonseling::where('siswa_id', $siswa->siswa_id)->count(),
                'kategori' => $totalPoin >= 50 ? 'Sangat Berat' : ($totalPoin >= 30 ? 'Berat' : 'Sedang')
            ];
        })->filter(function($item) {
            return $item['total_poin'] >= 30; // Kasus berat >= 30 poin
        })->sortByDesc('total_poin');
        
        return $this->exportToCSV($data, 'Laporan_Kasus_Berat', [
            'NIS', 'Nama Siswa', 'Kelas', 'Total Poin', 'Jumlah Pelanggaran', 'Jumlah Bimbingan', 'Kategori'
        ], function($item) {
            return [
                $item['nis'],
                $item['nama'],
                $item['kelas'],
                $item['total_poin'],
                $item['jumlah_pelanggaran'],
                $item['jumlah_bimbingan'],
                $item['kategori']
            ];
        });
    }
    
    private function laporanRekapBulanan($request)
    {
        $guruId = Auth::user()->guru_id;
        $bulan = $request->bulan ?? Carbon::now()->format('Y-m');
        $startDate = Carbon::parse($bulan)->startOfMonth();
        $endDate = Carbon::parse($bulan)->endOfMonth();
        
        $data = [];
        $data[] = ['=== REKAP BK BULANAN ==='];
        $data[] = ['Periode', $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y')];
        $data[] = [];
        
        $data[] = ['=== PELAKSANAAN SANKSI ==='];
        $totalSanksi = PelaksanaanSanksi::where('guru_pengawas', $guruId)
            ->whereBetween('tanggal_pelaksanaan', [$startDate, $endDate])
            ->count();
        $sanksiSelesai = PelaksanaanSanksi::where('guru_pengawas', $guruId)
            ->whereBetween('tanggal_pelaksanaan', [$startDate, $endDate])
            ->where('status', 'selesai')
            ->count();
        
        $data[] = ['Total Pelaksanaan Sanksi', $totalSanksi];
        $data[] = ['Sanksi Selesai', $sanksiSelesai];
        $data[] = ['Sanksi Proses', $totalSanksi - $sanksiSelesai];
        $data[] = [];
        
        $data[] = ['=== BIMBINGAN KONSELING ==='];
        $totalBimbingan = BimbinganKonseling::where('guru_konselor', $guruId)
            ->whereBetween('tanggal_konseling', [$startDate, $endDate])
            ->count();
        $bimbinganSelesai = BimbinganKonseling::where('guru_konselor', $guruId)
            ->whereBetween('tanggal_konseling', [$startDate, $endDate])
            ->where('status', 'selesai')
            ->count();
        
        $data[] = ['Total Bimbingan', $totalBimbingan];
        $data[] = ['Bimbingan Selesai', $bimbinganSelesai];
        $data[] = ['Bimbingan Proses', $totalBimbingan - $bimbinganSelesai];
        $data[] = [];
        
        $data[] = ['=== SISWA DIBINA ==='];
        $siswaDibina = PelaksanaanSanksi::where('guru_pengawas', $guruId)
            ->whereIn('status', ['proses', 'pending'])
            ->distinct('sanksi_id')
            ->count();
        
        $data[] = ['Jumlah Siswa Dibina', $siswaDibina];
        
        return $this->exportArrayToCSV($data, 'Rekap_BK_Bulanan_' . $bulan);
    }
    
    private function laporanRekapMingguan($request)
    {
        $guruId = Auth::user()->guru_id;
        $minggu = $request->minggu ?? Carbon::now()->format('Y-W');
        $startDate = Carbon::parse($minggu)->startOfWeek();
        $endDate = Carbon::parse($minggu)->endOfWeek();
        
        $data = [];
        $data[] = ['=== REKAP BK MINGGUAN ==='];
        $data[] = ['Periode', $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y')];
        $data[] = [];
        
        $data[] = ['=== AKTIVITAS HARIAN ==='];
        $data[] = ['Hari', 'Pelaksanaan Sanksi', 'Bimbingan Konseling'];
        
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $sanksi = PelaksanaanSanksi::where('guru_pengawas', $guruId)
                ->whereDate('tanggal_pelaksanaan', $date)
                ->count();
            
            $bimbingan = BimbinganKonseling::where('guru_konselor', $guruId)
                ->whereDate('tanggal_konseling', $date)
                ->count();
            
            $data[] = [$date->format('l, d/m/Y'), $sanksi, $bimbingan];
        }
        
        $data[] = [];
        $data[] = ['=== TOTAL MINGGUAN ==='];
        $totalSanksi = PelaksanaanSanksi::where('guru_pengawas', $guruId)
            ->whereBetween('tanggal_pelaksanaan', [$startDate, $endDate])
            ->count();
        $totalBimbingan = BimbinganKonseling::where('guru_konselor', $guruId)
            ->whereBetween('tanggal_konseling', [$startDate, $endDate])
            ->count();
        
        $data[] = ['Total Pelaksanaan Sanksi', $totalSanksi];
        $data[] = ['Total Bimbingan', $totalBimbingan];
        
        return $this->exportArrayToCSV($data, 'Rekap_BK_Mingguan_' . $minggu);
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
