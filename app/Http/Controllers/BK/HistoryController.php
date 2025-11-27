<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\BimbinganKonseling;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bimbingans = BimbinganKonseling::with(['siswa.kelas'])
            ->where('guru_konselor', $user->guru_id)
            ->latest()
            ->get();
            
        return view('bk.history', compact('bimbingans'));
    }
}