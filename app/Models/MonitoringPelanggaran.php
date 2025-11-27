<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonitoringPelanggaran extends Model
{
    protected $table = 'monitoring_pelanggarans';
    protected $primaryKey = 'monitoring_id';
    
    protected $fillable = [
        'pelanggaran_id',
        'guru_kepsek',
        'status_monitoring',
        'catatan_monitoring',
        'tanggal_monitoring',
        'tindak_lanjut'
    ];
    
    protected $casts = [
        'tanggal_monitoring' => 'date',
        'status_monitoring' => 'string'
    ];
    
    public function pelanggaran()
    {
        return $this->belongsTo(Pelanggaran::class, 'pelanggaran_id', 'pelanggaran_id');
    }
    
    public function guruKepsek()
    {
        return $this->belongsTo(Guru::class, 'guru_kepsek', 'guru_id');
    }
    
    // Auto-generate status based on total points
    public static function getStatusByPoin($totalPoin)
    {
        if ($totalPoin >= 1 && $totalPoin <= 15) {
            return 'Ringan';
        } elseif ($totalPoin >= 16 && $totalPoin <= 30) {
            return 'Sedang';
        } elseif ($totalPoin >= 31 && $totalPoin <= 50) {
            return 'Berat';
        } elseif ($totalPoin > 50) {
            return 'Sangat Berat';
        }
        return 'Tidak Ada';
    }
}
