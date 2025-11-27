<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Orangtua;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = ['user' => $user];
        
        switch ($user->level) {
            case 'siswa':
                $siswa = Siswa::with(['kelas', 'orangtua'])->where('user_id', $user->user_id)->first();
                $data['siswa'] = $siswa;
                break;
                
            case 'guru':
                $guru = Guru::where('nama_guru', $user->nama_lengkap)->first();
                $data['guru'] = $guru;
                break;
                
            case 'wali':
                $guru = Guru::where('nama_guru', $user->nama_lengkap)->first();
                $data['guru'] = $guru;
                break;
                
            case 'ortu':
                $orangtua = Orangtua::with('siswa')->where('user_id', $user->user_id)->first();
                $data['orangtua'] = $orangtua;
                break;
        }
        
        return view('profile', $data);
    }
}
