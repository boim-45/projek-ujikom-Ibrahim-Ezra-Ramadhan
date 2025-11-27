<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganKonseling;

class KonselingController extends Controller
{
    public function destroy($id)
    {
        try {
            $konseling = BimbinganKonseling::where('bk_id', $id)->firstOrFail();
            $konseling->delete();
            
            return redirect()->back()->with('success', 'Data konseling berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
