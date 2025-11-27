<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisPelanggaran;

class JenisPelanggaranController extends Controller
{
    public function jenis_pelanggaran()
    {
        $jenisPelanggarans = JenisPelanggaran::all();
        return view('admin.jenis_pelanggaran', compact('jenisPelanggarans'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggaran' => 'required',
            'poin' => 'required|integer|min:0',
            'kategori' => 'required|in:ringan,sedang,berat',
            'deskripsi' => 'required',
            'sanksi_rekomendasi' => 'required'
        ]);
        
        JenisPelanggaran::create($request->all());
        return redirect()->back()->with('success', 'Jenis pelanggaran berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $jenisPelanggaran = JenisPelanggaran::findOrFail($id);
        
        $request->validate([
            'nama_pelanggaran' => 'required',
            'poin' => 'required|integer|min:0',
            'kategori' => 'required|in:ringan,sedang,berat',
            'deskripsi' => 'required',
            'sanksi_rekomendasi' => 'required'
        ]);
        
        $jenisPelanggaran->update($request->all());
        return redirect()->back()->with('success', 'Jenis pelanggaran berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        JenisPelanggaran::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Jenis pelanggaran berhasil dihapus');
    }
}
