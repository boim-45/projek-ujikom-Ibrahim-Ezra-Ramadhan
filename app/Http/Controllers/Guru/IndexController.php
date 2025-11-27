<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggaran;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $guru = $user->guru;
        
        if (!$guru) {
            return view('guru.index', [
                'error' => 'Data guru tidak ditemukan. Silakan hubungi admin.',
                'totalPelanggaran' => 0,
                'pelanggaranMenunggu' => 0
            ]);
        }
        
        $totalPelanggaran = Pelanggaran::where('guru_pencatat', $guru->guru_id)->count();
        $pelanggaranMenunggu = Pelanggaran::where('guru_pencatat', $guru->guru_id)
            ->where('status_verifikasi', 'pending')->count();
            
        return view('guru.index', compact(
            'totalPelanggaran', 'pelanggaranMenunggu'
        ));
    }
}
