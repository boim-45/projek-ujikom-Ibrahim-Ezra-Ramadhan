<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sanksi extends Model
{
    protected $table = 'sanksis';
    protected $primaryKey = 'sanksi_id';
    
    protected $fillable = [
        'pelanggaran_id',
        'jenis_sanksi',
        'deskripsi_sanksi',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'catatan_pelaksanaan',
        'guru_penanggunjawab'
    ];
    
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'status' => 'string'
    ];
    
    public function pelanggaran()
    {
        return $this->belongsTo(Pelanggaran::class, 'pelanggaran_id', 'pelanggaran_id');
    }
    
    public function guruPenanggungJawab()
    {
        return $this->belongsTo(Guru::class, 'guru_penanggunjawab', 'guru_id');
    }
    
    public function pelaksanaanSanksi()
    {
        return $this->hasMany(PelaksanaanSanksi::class, 'sanksi_id', 'sanksi_id');
    }
}