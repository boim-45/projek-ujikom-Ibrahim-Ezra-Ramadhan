<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\TahunAjaran;
use App\Models\MonitoringPelanggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        // Get selected tahun ajaran or default to active one
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        if (!$selectedTahunAjaran && !$request->has('tahun_ajaran_id')) {
            $activeTahunAjaran = TahunAjaran::where('status_aktif', true)->first();
            $selectedTahunAjaran = $activeTahunAjaran ? $activeTahunAjaran->tahun_ajaran_id : null;
        }
        
        // Get siswa with pelanggaran count
        $siswaQuery = Siswa::with(['kelas', 'pelanggaran', 'prestasi'])
            ->withCount([
                'pelanggaran' => function($query) use ($selectedTahunAjaran) {
                    if ($selectedTahunAjaran) {
                        $query->where('tahun_ajaran_id', $selectedTahunAjaran);
                    }
                },
                'prestasi' => function($query) use ($selectedTahunAjaran) {
                    if ($selectedTahunAjaran) {
                        $query->where('tahun_ajaran_id', $selectedTahunAjaran);
                    }
                }
            ])
            ->withSum([
                'pelanggaran as total_poin_pelanggaran' => function($query) use ($selectedTahunAjaran) {
                    if ($selectedTahunAjaran) {
                        $query->where('tahun_ajaran_id', $selectedTahunAjaran);
                    }
                }
            ], 'poin')
            ->withSum([
                'prestasi as total_poin_prestasi' => function($query) use ($selectedTahunAjaran) {
                    if ($selectedTahunAjaran) {
                        $query->where('tahun_ajaran_id', $selectedTahunAjaran);
                    }
                }
            ], 'poin');
            
        $siswas = $siswaQuery->get();
        
        return view('kesiswaan.monitoring', compact('siswas', 'tahunAjarans', 'selectedTahunAjaran'));
    }
    
    public function show(Request $request, $id)
    {
        $siswa = Siswa::with('kelas')->findOrFail($id);
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        // Get selected tahun ajaran or default to active one
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        if (!$selectedTahunAjaran && !$request->has('tahun_ajaran_id')) {
            $activeTahunAjaran = TahunAjaran::where('status_aktif', true)->first();
            $selectedTahunAjaran = $activeTahunAjaran ? $activeTahunAjaran->tahun_ajaran_id : null;
        }
        
        // Get pelanggaran with filter
        $pelanggaranQuery = Pelanggaran::with(['jenisPelanggaran', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $id);
            
        if ($selectedTahunAjaran) {
            $pelanggaranQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $pelanggarans = $pelanggaranQuery->latest('tanggal')->get();
        
        // Get prestasi with filter
        $prestasiQuery = Prestasi::with(['jenisPrestasi', 'guruPencatat', 'tahunAjaran'])
            ->where('siswa_id', $id);
            
        if ($selectedTahunAjaran) {
            $prestasiQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $prestasis = $prestasiQuery->latest('tanggal')->get();
        
        // Get monitoring notes
        $monitoringQuery = MonitoringPelanggaran::with(['pelanggaran.jenisPelanggaran'])
            ->whereHas('pelanggaran', function($query) use ($id, $selectedTahunAjaran) {
                $query->where('siswa_id', $id);
                if ($selectedTahunAjaran) {
                    $query->where('tahun_ajaran_id', $selectedTahunAjaran);
                }
            });
            
        $monitorings = $monitoringQuery->latest('created_at')->get();
        
        return view('kesiswaan.monitoring-detail', compact('siswa', 'pelanggarans', 'prestasis', 'monitorings', 'tahunAjarans', 'selectedTahunAjaran'));
    }
    
    public function addCatatan(Request $request, Pelanggaran $pelanggaran)
    {
        $request->validate([
            'catatan' => 'required|string|max:500'
        ]);
        
        MonitoringPelanggaran::create([
            'pelanggaran_id' => $pelanggaran->pelanggaran_id,
            'catatan' => $request->catatan,
            'tanggal_monitoring' => now()
        ]);
        
        return redirect()->back()->with('success', 'Catatan monitoring berhasil ditambahkan');
    }
    
    public function deleteCatatan($id)
    {
        $monitoring = MonitoringPelanggaran::findOrFail($id);
        $monitoring->delete();
        
        return redirect()->back()->with('success', 'Catatan monitoring berhasil dihapus');
    }
}