<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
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
        
        return view('bk.profile', compact('guru'));
    }
}