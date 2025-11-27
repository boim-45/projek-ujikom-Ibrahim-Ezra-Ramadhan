<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $kelas = Kelas::where('wali_kelas_id', $user->user_id)->first();
        
        if (!$kelas) {
            return view('wali.siswa', [
                'siswaList' => collect(),
                'kelas' => null
            ]);
        }
        
        $siswaList = Siswa::where('kelas_id', $kelas->kelas_id)
            ->withCount([
                'pelanggaran as total_pelanggaran' => function($query) {
                    $query->where('status_verifikasi', 'verified');
                },
                'prestasi as total_prestasi' => function($query) {
                    $query->where('status_verifikasi', 'verified');
                }
            ])
            ->get()
            ->map(function($siswa) {
                $siswa->total_poin_pelanggaran = DB::table('pelanggarans')
                    ->where('pelanggarans.siswa_id', $siswa->siswa_id)
                    ->where('pelanggarans.status_verifikasi', 'verified')
                    ->sum('pelanggarans.poin');
                
                $siswa->total_poin_prestasi = DB::table('prestasis')
                    ->where('prestasis.siswa_id', $siswa->siswa_id)
                    ->where('prestasis.status_verifikasi', 'verified')
                    ->sum('prestasis.poin');
                
                return $siswa;
            });
        
        return view('wali.siswa', compact('siswaList', 'kelas'));
    }
    
    public function detail($id)
    {
        $user = Auth::user();
        $kelas = Kelas::where('wali_kelas_id', $user->user_id)->first();
        
        if (!$kelas) {
            return redirect()->back()->with('error', 'Anda tidak memiliki kelas yang diwali kelaskan');
        }
        
        $siswa = Siswa::where('siswa_id', $id)
            ->where('kelas_id', $kelas->kelas_id)
            ->with([
                'pelanggaran' => function($query) {
                    $query->where('status_verifikasi', 'verified')
                          ->with(['jenisPelanggaran', 'guruPencatat'])
                          ->orderBy('tanggal', 'desc');
                },
                'prestasi' => function($query) {
                    $query->where('status_verifikasi', 'verified')
                          ->with(['jenisPrestasi', 'guruPencatat'])
                          ->orderBy('tanggal', 'desc');
                }
            ])
            ->first();
        
        if (!$siswa) {
            return redirect()->back()->with('error', 'Siswa tidak ditemukan atau bukan siswa di kelas Anda');
        }
        
        return view('wali.siswa-detail', compact('siswa', 'kelas'));
    }
}