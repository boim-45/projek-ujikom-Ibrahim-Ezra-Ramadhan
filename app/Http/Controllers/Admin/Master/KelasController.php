<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\User;

class KelasController extends Controller
{
    public function kelas()
    {
        $kelas = Kelas::with('waliKelas')->get();
        $gurus = Guru::all();
        $waliKelas = User::where('level', 'wali')->where('is_active', true)->get();
        return view('admin.kelas', compact('kelas', 'gurus', 'waliKelas'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'jurusan' => 'required',
            'kapasitas' => 'required|integer|min:1',
            'wali_kelas_id' => 'nullable|exists:users,user_id'
        ]);
        
        Kelas::create($request->all());
        return redirect()->back()->with('success', 'Kelas berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        
        $request->validate([
            'nama_kelas' => 'required',
            'jurusan' => 'required',
            'kapasitas' => 'required|integer|min:1',
            'wali_kelas_id' => 'nullable|exists:users,user_id'
        ]);
        
        $kelas->update($request->all());
        return redirect()->back()->with('success', 'Kelas berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        Kelas::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Kelas berhasil dihapus');
    }
}
