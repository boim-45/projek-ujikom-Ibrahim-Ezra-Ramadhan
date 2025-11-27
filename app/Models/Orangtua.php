<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orangtua extends Model
{
    protected $table = 'orangtua';
    protected $primaryKey = 'orangtua_id';
    
    protected $fillable = [
        'user_id',
        'siswa_id',
        'hubungan',
        'nama_orangtua',
        'pekerjaan',
        'pendidikan',
        'no_telp',
        'alamat'
    ];
    
    protected $casts = [
        'hubungan' => 'string'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }
}