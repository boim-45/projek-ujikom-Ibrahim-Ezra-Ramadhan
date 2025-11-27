<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\BimbinganKonseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('bk.laporan');
    }
    
    public function generate(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_bimbingan' => 'nullable|string'
        ]);
        
        $user = Auth::user();
        $query = BimbinganKonseling::with(['siswa.kelas'])
            ->where('guru_konselor', $user->guru_id)
            ->whereBetween('created_at', [$request->tanggal_mulai, $request->tanggal_selesai]);
            
        if ($request->jenis_bimbingan) {
            $query->where('jenis_bimbingan', $request->jenis_bimbingan);
        }
        
        $bimbingans = $query->get();
        
        $pdf = Pdf::loadView('bk.laporan-pdf', compact(
            'bimbingans', 
            'request'
        ));
        
        return $pdf->download('laporan-bimbingan-konseling.pdf');
    }
}