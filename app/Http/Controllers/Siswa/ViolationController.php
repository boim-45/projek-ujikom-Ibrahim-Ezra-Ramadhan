<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Pelanggaran;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViolationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $siswa = Siswa::where('user_id', $user->user_id)->with('kelas')->first();
        
        if (!$siswa) {
            return view('siswa.violation', ['error' => 'Data siswa tidak ditemukan.']);
        }
        
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        if (!$selectedTahunAjaran && !$request->has('tahun_ajaran_id')) {
            $activeTahunAjaran = TahunAjaran::where('status_aktif', true)->first();
            $selectedTahunAjaran = $activeTahunAjaran ? $activeTahunAjaran->tahun_ajaran_id : null;
        }
        
        $pelanggaranQuery = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $siswa->siswa_id);
            
        if ($selectedTahunAjaran) {
            $pelanggaranQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $pelanggarans = $pelanggaranQuery->latest('tanggal')->get();
            
        $totalPoin = $pelanggarans->where('status_verifikasi', 'verified')->sum('poin');
        
        return view('siswa.violation', compact('siswa', 'pelanggarans', 'totalPoin', 'tahunAjarans', 'selectedTahunAjaran'));
    }
}