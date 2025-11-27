<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sanksi;
use App\Models\Pelanggaran;
use App\Models\Guru;
use Illuminate\Http\Request;

class SanksiController extends Controller
{
    public function index()
    {
        $sanksis = Sanksi::whereHas('pelanggaran.siswa')->with([
                'pelanggaran.siswa.kelas', 
                'pelanggaran.jenisPelanggaran', 
                'guruPenanggungJawab',
                'pelanggaran.siswa.pelanggaran' => function($query) {
                    $query->where('status_verifikasi', 'verified');
                }
            ])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Tambahkan total poin untuk setiap sanksi
        $sanksis->each(function($sanksi) {
            if ($sanksi->pelanggaran && $sanksi->pelanggaran->siswa) {
                $totalPoin = $sanksi->pelanggaran->siswa->pelanggaran
                    ->where('status_verifikasi', 'verified')
                    ->sum('poin');
                $sanksi->total_poin = $totalPoin;
            } else {
                $sanksi->total_poin = 0;
            }
        });
        
        return view('monitoring.sanksi', compact('sanksis'));
    }
    
    public function update(Request $request, $id)
    {
        $sanksi = Sanksi::findOrFail($id);
        
        $request->validate([
            'status' => 'required|string',
            'catatan_pelaksanaan' => 'nullable|string'
        ]);
        
        $sanksi->update([
            'status' => $request->status,
            'catatan_pelaksanaan' => $request->catatan_pelaksanaan
        ]);
        
        return redirect()->back()->with('success', 'Status sanksi berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        Sanksi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Sanksi berhasil dihapus');
    }
}
