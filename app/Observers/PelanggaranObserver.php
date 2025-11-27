<?php

namespace App\Observers;

use App\Models\Pelanggaran;
use App\Models\Sanksi;
use App\Models\JenisSanksi;
use App\Helpers\SanksiHelper;

class PelanggaranObserver
{
    public function updated(Pelanggaran $pelanggaran)
    {
        if ($pelanggaran->isDirty('status_verifikasi') && $pelanggaran->status_verifikasi == 'verified') {
            $totalPoin = Pelanggaran::where('siswa_id', $pelanggaran->siswa_id)
                ->where('status_verifikasi', 'verified')
                ->sum('poin');
            
            $sanksiData = SanksiHelper::getSanksiByPoin($totalPoin);
            
            if ($sanksiData) {
                $jenisSanksi = JenisSanksi::firstOrCreate(
                    ['nama_sanksi' => $sanksiData['jenis_sanksi']],
                    ['kategori' => $sanksiData['kategori'], 'deskripsi' => $sanksiData['jenis_sanksi']]
                );
                
                Sanksi::updateOrCreate(
                    ['pelanggaran_id' => $pelanggaran->pelanggaran_id],
                    [
                        'jenis_sanksi_id' => $jenisSanksi->jenis_sanksi_id,
                        'tanggal_sanksi' => now(),
                        'status' => 'pending'
                    ]
                );
            }
        }
    }
}
