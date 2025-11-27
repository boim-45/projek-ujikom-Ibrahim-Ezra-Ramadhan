<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\BimbinganKonseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataController extends Controller
{
    public function deletePelanggaran($id)
    {
        $user = Auth::user();
        
        if ($user->level !== 'admin') {
            return redirect()->back()->with('error', 'Hanya admin yang dapat menghapus data.');
        }
        
        try {
            $pelanggaran = Pelanggaran::with('sanksi')->findOrFail($id);
            
            // Cek apakah ada sanksi terkait
            if ($pelanggaran->sanksi()->exists()) {
                return redirect()->back()->with('error', 'Tidak dapat menghapus pelanggaran karena masih ada sanksi terkait. Hapus sanksi terlebih dahulu.');
            }
            
            $pelanggaran->delete();
            
            return redirect()->back()->with('success', 'Data pelanggaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus pelanggaran karena masih ada data terkait.');
        }
    }
    
    public function deletePrestasi($id)
    {
        $user = Auth::user();
        
        if ($user->level !== 'admin') {
            return redirect()->back()->with('error', 'Hanya admin yang dapat menghapus data.');
        }
        
        $prestasi = Prestasi::findOrFail($id);
        $prestasi->delete();
        
        return redirect()->back()->with('success', 'Data prestasi berhasil dihapus.');
    }
    
    public function deleteBimbingan($id)
    {
        $user = Auth::user();
        
        if ($user->level !== 'admin') {
            return redirect()->back()->with('error', 'Hanya admin yang dapat menghapus data.');
        }
        
        $bimbingan = BimbinganKonseling::findOrFail($id);
        $bimbingan->delete();
        
        return redirect()->back()->with('success', 'Data bimbingan konseling berhasil dihapus.');
    }
}
