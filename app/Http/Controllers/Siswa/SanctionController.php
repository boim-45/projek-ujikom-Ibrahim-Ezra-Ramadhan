<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Sanksi;
use App\Models\PelaksanaanSanksi;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SanctionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $siswa = Siswa::where('user_id', $user->user_id)->with('kelas')->first();
        
        if (!$siswa) {
            return view('siswa.sanction', ['error' => 'Data siswa tidak ditemukan.']);
        }
        
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        if (!$selectedTahunAjaran && !$request->has('tahun_ajaran_id')) {
            $activeTahunAjaran = TahunAjaran::where('status_aktif', true)->first();
            $selectedTahunAjaran = $activeTahunAjaran ? $activeTahunAjaran->tahun_ajaran_id : null;
        }
        
        $sanksiQuery = Sanksi::with(['pelanggaran.jenisPelanggaran', 'guruPenanggungJawab'])
            ->whereHas('pelanggaran', function($q) use ($siswa, $selectedTahunAjaran) {
                $q->where('siswa_id', $siswa->siswa_id);
                if ($selectedTahunAjaran) {
                    $q->where('tahun_ajaran_id', $selectedTahunAjaran);
                }
            });
            
        $sanksis = $sanksiQuery->latest('created_at')->get();
            
        $pelaksanaanQuery = PelaksanaanSanksi::with(['sanksi.pelanggaran.jenisPelanggaran', 'guruPengawas'])
            ->whereHas('sanksi.pelanggaran', function($q) use ($siswa, $selectedTahunAjaran) {
                $q->where('siswa_id', $siswa->siswa_id);
                if ($selectedTahunAjaran) {
                    $q->where('tahun_ajaran_id', $selectedTahunAjaran);
                }
            });
            
        $pelaksanaanSanksis = $pelaksanaanQuery->latest('tanggal_pelaksanaan')->get();
        
        return view('siswa.sanction', compact('siswa', 'sanksis', 'pelaksanaanSanksis', 'tahunAjarans', 'selectedTahunAjaran'));
    }
}