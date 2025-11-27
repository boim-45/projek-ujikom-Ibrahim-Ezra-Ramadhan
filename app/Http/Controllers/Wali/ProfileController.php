<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $guru = $user->guru;
        
        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan. Silakan hubungi admin.');
        }
        
        $kelas = Kelas::with('siswa')->where('wali_kelas', $guru->guru_id)->first();
        
        return view('wali.profile', compact('guru', 'kelas'));
    }
}