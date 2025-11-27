<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaController extends Controller
{
    public function siswa()
    {
        $siswas = Siswa::with(['kelas', 'user'])->get();
        $kelas = Kelas::all();
        $users = \App\Models\User::where('level', 'siswa')
            ->whereNotIn('user_id', Siswa::whereNotNull('user_id')->pluck('user_id'))
            ->get();
        return view('admin.siswa', compact('siswas', 'kelas', 'users'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nisn' => 'required|unique:siswas,nisn',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'kelas_id' => 'nullable|exists:kelas,kelas_id',
            'user_id' => 'nullable|exists:users,user_id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $data = $request->all();
        
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/foto_siswa'), $filename);
            $data['foto'] = $filename;
        }
        
        if ($request->user_id) {
            $data['user_id'] = $request->user_id;
        }
        Siswa::create($data);
        return redirect()->back()->with('success', 'Siswa berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        
        $request->validate([
            'nis' => 'required|unique:siswas,nis,' . $id . ',siswa_id',
            'nisn' => 'required|unique:siswas,nisn,' . $id . ',siswa_id',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'kelas_id' => 'nullable|exists:kelas,kelas_id',
            'user_id' => 'nullable|exists:users,user_id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $data = $request->all();
        
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($siswa->foto && file_exists(public_path('uploads/foto_siswa/' . $siswa->foto))) {
                unlink(public_path('uploads/foto_siswa/' . $siswa->foto));
            }
            
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/foto_siswa'), $filename);
            $data['foto'] = $filename;
        }
        
        $siswa->update($data);
        return redirect()->back()->with('success', 'Siswa berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Siswa berhasil dihapus');
    }
}
