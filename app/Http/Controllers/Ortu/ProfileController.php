<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Orangtua;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orangtua = Orangtua::with('siswa.kelas')->where('user_id', $user->user_id)->first();
        
        if (!$orangtua) {
            return redirect()->back()->with('error', 'Data orang tua tidak ditemukan. Silakan hubungi admin.');
        }
        
        return view('ortu.profile', compact('orangtua'));
    }
}