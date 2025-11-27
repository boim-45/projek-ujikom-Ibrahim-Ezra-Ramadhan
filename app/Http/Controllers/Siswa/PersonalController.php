<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class PersonalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $siswa = Siswa::where('user_id', $user->user_id)->with(['kelas', 'orangtua'])->first();
        
        if (!$siswa) {
            return view('siswa.personal', [
                'error' => 'Data siswa tidak ditemukan. Silakan hubungi admin.',
                'siswa' => null
            ]);
        }
        
        return view('siswa.personal', compact('siswa'));
    }
}