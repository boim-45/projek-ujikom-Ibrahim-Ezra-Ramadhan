<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Orangtua;
use App\Models\Siswa;
use App\Models\User;

class OrangtuaController extends Controller
{
    public function orangtua()
    {
        $orangtuas = Orangtua::with(['siswa.kelas', 'user'])->get();
        $siswas = Siswa::with('kelas')->get();
        $users = User::where('level', 'ortu')->get();
        return view('admin.orangtua', compact('orangtuas', 'siswas', 'users'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,user_id',
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'hubungan' => 'required|in:ayah,ibu,wali',
            'nama_orangtua' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'pendidikan' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string'
        ]);
        
        Orangtua::create($request->all());
        return redirect()->back()->with('success', 'Data orang tua berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $orangtua = Orangtua::findOrFail($id);
        
        $request->validate([
            'user_id' => 'required|exists:users,user_id',
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'hubungan' => 'required|in:ayah,ibu,wali',
            'nama_orangtua' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'pendidikan' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string'
        ]);
        
        $orangtua->update($request->all());
        return redirect()->back()->with('success', 'Data orang tua berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        Orangtua::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data orang tua berhasil dihapus');
    }
}