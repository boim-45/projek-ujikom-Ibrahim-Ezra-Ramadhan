<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BimbinganKonseling extends Model
{
    protected $table = 'bimbingan_konselings';
    protected $primaryKey = 'bk_id';
    
    protected $fillable = [
        'siswa_id',
        'guru_konselor',
        'tahun_ajaran_id',
        'jenis_layanan',
        'topik',
        'keluhan_masalah',
        'tindakan_solusi',
        'status',
        'tanggal_konseling',
        'tanggal_tindak_lanjut',
        'hasil_evaluasi'
    ];
    
    protected $casts = [
        'tanggal_konseling' => 'date',
        'tanggal_tindak_lanjut' => 'date',
        'jenis_layanan' => 'string',
        'status' => 'string'
    ];
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }
    
    public function guruKonselor()
    {
        return $this->belongsTo(Guru::class, 'guru_konselor', 'guru_id');
    }
    
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id', 'tahun_ajaran_id');
    }
}
