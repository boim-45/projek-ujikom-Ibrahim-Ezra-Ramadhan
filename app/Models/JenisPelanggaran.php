<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPelanggaran extends Model
{
    protected $table = 'jenis_pelanggarans';
    protected $primaryKey = 'jenis_pelanggaran_id';
    
    protected $fillable = [
        'nama_pelanggaran',
        'poin',
        'kategori',
        'deskripsi',
        'sanksi_rekomendasi'
    ];
    
    protected $casts = [
        'kategori' => 'string'
    ];
    
    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class, 'jenis_pelanggaran_id', 'jenis_pelanggaran_id');
    }
    
    public function sanksi()
    {
        return $this->hasManyThrough(Sanksi::class, Pelanggaran::class, 'jenis_pelanggaran_id', 'pelanggaran_id', 'jenis_pelanggaran_id', 'pelanggaran_id');
    }
}