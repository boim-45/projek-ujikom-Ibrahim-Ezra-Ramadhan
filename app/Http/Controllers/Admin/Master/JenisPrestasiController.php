<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisPrestasi;

class JenisPrestasiController extends Controller
{
    public function jenis_prestasi()
    {
        $jenisPrestasiS = JenisPrestasi::all();
        return view('admin.jenis_prestasi', compact('jenisPrestasiS'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_prestasi' => 'required',
            'poin' => 'required|integer|min:0',
            'kategori' => 'required|in:akademik,non_akademik',
            'deskripsi' => 'required',
            'reward' => 'required'
        ]);
        
        JenisPrestasi::create($request->all());
        return redirect()->back()->with('success', 'Jenis prestasi berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $jenisPrestasi = JenisPrestasi::findOrFail($id);
        
        $request->validate([
            'nama_prestasi' => 'required',
            'poin' => 'required|integer|min:0',
            'kategori' => 'required|in:akademik,non_akademik',
            'deskripsi' => 'required',
            'reward' => 'required'
        ]);
        
        $jenisPrestasi->update($request->all());
        return redirect()->back()->with('success', 'Jenis prestasi berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        JenisPrestasi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Jenis prestasi berhasil dihapus');
    }
}
