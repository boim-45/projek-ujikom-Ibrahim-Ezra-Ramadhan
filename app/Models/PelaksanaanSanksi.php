<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelaksanaanSanksi extends Model
{
    protected $table = 'pelaksanaan_sanksi';
    protected $primaryKey = 'pelaksanaan_id';
    
    protected $fillable = [
        'sanksi_id',
        'tanggal_pelaksanaan',
        'deskripsi_pelaksanaan',
        'bukti_pelaksanaan',
        'status',
        'catatan',
        'guru_pengawas'
    ];
    
    protected $casts = [
        'tanggal_pelaksanaan' => 'date',
        'status' => 'string'
    ];
    
    public function sanksi()
    {
        return $this->belongsTo(Sanksi::class, 'sanksi_id', 'sanksi_id');
    }
    
    public function guruPengawas()
    {
        return $this->belongsTo(Guru::class, 'guru_pengawas', 'guru_id');
    }
}