<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'guru_id';
    
    protected $fillable = [
        'user_id',
        'nip',
        'nama_guru',
        'jenis_kelamin',
        'bidang_studi',
        'email',
        'no_telp',
        'status'
    ];
    
    protected $casts = [
        'jenis_kelamin' => 'string',
        'status' => 'string'
    ];
    
    // Accessor untuk nama (karena di database nama_guru)
    public function getNamaAttribute()
    {
        return $this->nama_guru;
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    public function kelasWali()
    {
        return $this->hasOne(Kelas::class, 'wali_kelas_id', 'guru_id');
    }
    
    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class, 'guru_pencatat', 'guru_id');
    }
    
    public function prestasi()
    {
        return $this->hasMany(Prestasi::class, 'guru_pencatat', 'guru_id');
    }
    
    public function bimbinganKonseling()
    {
        return $this->hasMany(BimbinganKonseling::class, 'guru_konselor', 'guru_id');
    }
    
    public function sanksiPenanggungJawab()
    {
        return $this->hasMany(Sanksi::class, 'guru_penanggunjawab', 'guru_id');
    }
    
    public function pelaksanaanSanksiPengawas()
    {
        return $this->hasMany(PelaksanaanSanksi::class, 'guru_pengawas', 'guru_id');
    }
    
    public function monitoringPelanggaran()
    {
        return $this->hasMany(MonitoringPelanggaran::class, 'guru_kepsek', 'guru_id');
    }
}
