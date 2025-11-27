<?php

namespace App\Observers;

use App\Models\Pelanggaran;
use App\Models\Sanksi;
use App\Models\PelaksanaanSanksi;
use App\Models\Siswa;
use App\Helpers\SanksiHelper;
use Illuminate\Support\Facades\DB;

class SanksiObserver
{
    public function created(Pelanggaran $pelanggaran)
    {
        $this->checkAndCreateSanksi($pelanggaran->siswa_id);
    }
    
    public function updated(Pelanggaran $pelanggaran)
    {
        if ($pelanggaran->wasChanged('status_verifikasi') && $pelanggaran->status_verifikasi == 'verified') {
            $this->checkAndCreateSanksi($pelanggaran->siswa_id);
        }
    }
    
    private function checkAndCreateSanksi($siswaId)
    {
        // Hitung total poin pelanggaran siswa yang sudah diverifikasi
        $totalPoin = DB::table('pelanggarans')
            ->where('siswa_id', $siswaId)
            ->where('status_verifikasi', 'verified')
            ->sum('poin');
            
        // Dapatkan sanksi berdasarkan total poin
        $sanksiData = SanksiHelper::getSanksiByPoin($totalPoin);
        
        if ($sanksiData) {
            // Cek apakah sudah ada sanksi dengan jenis yang sama untuk siswa ini
            $existingSanksi = Sanksi::whereHas('pelanggaran', function($query) use ($siswaId) {
                $query->where('siswa_id', $siswaId);
            })->where('jenis_sanksi', $sanksiData['jenis_sanksi'])->first();
            
            if (!$existingSanksi) {
                // Ambil pelanggaran terakhir sebagai referensi
                $lastPelanggaran = DB::table('pelanggarans')
                    ->where('siswa_id', $siswaId)
                    ->where('status_verifikasi', 'verified')
                    ->orderBy('tanggal', 'desc')
                    ->first();
                
                if ($lastPelanggaran) {
                    // Tentukan tanggal mulai dan selesai
                    $tanggalMulai = now();
                    $tanggalSelesai = $sanksiData['durasi_hari'] ? 
                        now()->addDays($sanksiData['durasi_hari']) : null;
                    
                    // Get guru_penanggunjawab from session (kesiswaan yang verifikasi)
                    $guruPenanggungJawab = session('guru_penanggung_jawab_sanksi', 1);
                    
                    // Get guru BK untuk pengawas (default first BK user)
                    $guruBK = DB::table('users')
                        ->join('guru', 'users.user_id', '=', 'guru.user_id')
                        ->where('users.level', 'bk')
                        ->select('guru.guru_id')
                        ->first();
                    $guruPengawas = $guruBK ? $guruBK->guru_id : 1;
                    
                    // Buat sanksi baru
                    $sanksi = Sanksi::create([
                        'pelanggaran_id' => $lastPelanggaran->pelanggaran_id,
                        'jenis_sanksi' => $sanksiData['jenis_sanksi'],
                        'deskripsi_sanksi' => $sanksiData['deskripsi_sanksi'] . " (Total Poin: {$totalPoin})",
                        'tanggal_mulai' => $tanggalMulai,
                        'tanggal_selesai' => $tanggalSelesai,
                        'status' => 'direncanakan',
                        'catatan_pelaksanaan' => "Sanksi otomatis berdasarkan total poin pelanggaran: {$totalPoin}",
                        'guru_penanggunjawab' => $guruPenanggungJawab
                    ]);
                    
                    // Buat 1 data pelaksanaan sanksi awal dengan status terjadwal
                    PelaksanaanSanksi::create([
                        'sanksi_id' => $sanksi->sanksi_id,
                        'tanggal_pelaksanaan' => $tanggalMulai,
                        'deskripsi_pelaksanaan' => 'Pelaksanaan sanksi awal - menunggu tindak lanjut dari BK',
                        'status' => 'terjadwal',
                        'catatan' => 'Dibuat otomatis oleh sistem',
                        'guru_pengawas' => $guruPengawas
                    ]);
                }
            }
        }
    }
}