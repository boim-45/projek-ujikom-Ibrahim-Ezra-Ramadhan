<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSanksi extends Model
{
    protected $table = 'jenis_sanksi';
    
    protected $fillable = [
        'nama_sanksi',
        'kategori',
        'deskripsi'
    ];
}