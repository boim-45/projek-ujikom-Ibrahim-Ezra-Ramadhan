<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $selectedKelas = $request->get('kelas_id');
        
        $siswaQuery = Siswa::with('kelas');
        
        if ($selectedKelas) {
            $siswaQuery->where('kelas_id', $selectedKelas);
        }
        
        $siswas = $siswaQuery->orderBy('nama_siswa')->get();
        
        return view('guru.siswa', compact('siswas', 'kelas', 'selectedKelas'));
    }
}
