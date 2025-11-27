<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TahunAjaran;

class TahunAjaranController extends Controller
{
    public function tahun_ajaran()
    {
        $tahunAjarans = TahunAjaran::all();
        return view('admin.tahun_ajaran', compact('tahunAjarans'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'kode_tahun' => 'required|unique:tahun_ajarans,kode_tahun',
            'tahun_ajaran' => 'required',
            'semester' => 'required|in:1,2',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai'
        ]);
        
        // Jika status aktif dicentang, nonaktifkan yang lain
        if ($request->has('status_aktif')) {
            TahunAjaran::where('status_aktif', true)->update(['status_aktif' => false]);
        }
        
        TahunAjaran::create($request->all());
        return redirect()->back()->with('success', 'Tahun ajaran berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        
        $request->validate([
            'kode_tahun' => 'required|unique:tahun_ajarans,kode_tahun,' . $id . ',tahun_ajaran_id',
            'tahun_ajaran' => 'required',
            'semester' => 'required|in:1,2',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai'
        ]);
        
        // Jika status aktif dicentang, nonaktifkan yang lain
        if ($request->has('status_aktif')) {
            TahunAjaran::where('status_aktif', true)->where('tahun_ajaran_id', '!=', $id)->update(['status_aktif' => false]);
        }
        
        $tahunAjaran->update($request->all());
        return redirect()->back()->with('success', 'Tahun ajaran berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        TahunAjaran::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Tahun ajaran berhasil dihapus');
    }
}
