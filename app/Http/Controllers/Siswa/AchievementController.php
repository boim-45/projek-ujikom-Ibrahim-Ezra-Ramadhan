<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Prestasi;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $siswa = Siswa::where('user_id', $user->user_id)->with('kelas')->first();
        
        if (!$siswa) {
            return view('siswa.achievement', ['error' => 'Data siswa tidak ditemukan.']);
        }
        
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        if (!$selectedTahunAjaran && !$request->has('tahun_ajaran_id')) {
            $activeTahunAjaran = TahunAjaran::where('status_aktif', true)->first();
            $selectedTahunAjaran = $activeTahunAjaran ? $activeTahunAjaran->tahun_ajaran_id : null;
        }
        
        $prestasiQuery = Prestasi::with(['jenisPrestasi', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $siswa->siswa_id);
            
        if ($selectedTahunAjaran) {
            $prestasiQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $prestasis = $prestasiQuery->latest('tanggal')->get();
            
        $totalPoin = $prestasis->where('status_verifikasi', 'verified')->sum('poin');
        
        return view('siswa.achievement', compact('siswa', 'prestasis', 'totalPoin', 'tahunAjarans', 'selectedTahunAjaran'));
    }
}