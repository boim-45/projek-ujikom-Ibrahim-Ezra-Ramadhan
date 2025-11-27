<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPrestasi extends Model
{
    protected $table = 'jenis_prestasis';
    protected $primaryKey = 'jenis_prestasi_id';
    
    protected $fillable = [
        'nama_prestasi',
        'poin',
        'kategori',
        'deskripsi',
        'reward'
    ];
    
    protected $casts = [
        'kategori' => 'string'
    ];
    
    public function prestasi()
    {
        return $this->hasMany(Prestasi::class, 'jenis_prestasi_id', 'jenis_prestasi_id');
    }
}