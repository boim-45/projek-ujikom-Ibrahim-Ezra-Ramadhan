<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    
    protected $fillable = [
        'username',
        'password',
        'nama_lengkap',
        'level',
        'can_verify',
        'is_active',
        'last_login',
        'guru_id',
        'siswa_id'
    ];
    
    protected $casts = [
        'can_verify' => 'boolean',
        'is_active' => 'boolean',
        'last_login' => 'datetime',
        'level' => 'string'
    ];
    
    // Accessor untuk role compatibility
    public function getRoleAttribute()
    {
        return $this->level;
    }
    
    protected $hidden = [
        'password'
    ];
    
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
    

    
    public function orangtua()
    {
        return $this->hasOne(Orangtua::class, 'user_id', 'user_id');
    }
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }
    
    public function guru()
    {
        return $this->hasOne(Guru::class, 'user_id', 'user_id');
    }
}
