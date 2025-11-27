<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajarans';
    protected $primaryKey = 'tahun_ajaran_id';
    
    protected $fillable = [
        'kode_tahun',
        'tahun_ajaran',
        'semester',
        'status_aktif',
        'tanggal_mulai',
        'tanggal_selesai'
    ];
    
    protected $casts = [
        'status_aktif' => 'boolean',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date'
    ];
    
    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class, 'tahun_ajaran_id', 'tahun_ajaran_id');
    }
    
    public function prestasi()
    {
        return $this->hasMany(Prestasi::class, 'tahun_ajaran_id', 'tahun_ajaran_id');
    }
    
    public function bimbinganKonseling()
    {
        return $this->hasMany(BimbinganKonseling::class, 'tahun_ajaran_id', 'tahun_ajaran_id');
    }
}