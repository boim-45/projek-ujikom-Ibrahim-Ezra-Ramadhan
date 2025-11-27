<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function guru()
    {
        // Ambil guru yang punya relasi user
        $gurus = Guru::with('user')
            ->whereHas('user')
            ->get();
        
        $users = \App\Models\User::whereIn('level', ['guru', 'bk', 'kesiswaan', 'wali'])
            ->whereNotIn('user_id', Guru::whereNotNull('user_id')->pluck('user_id'))
            ->get();
        
        return view('admin.guru', compact('gurus', 'users'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:guru,nip',
            'user_id' => 'required|exists:users,user_id',
            'jenis_kelamin' => 'required|in:L,P',
            'bidang_studi' => 'required',
            'email' => 'required|email|unique:guru,email',
            'no_telp' => 'required',
            'status' => 'required|in:aktif,non_aktif'
        ]);
        
        $user = \App\Models\User::findOrFail($request->user_id);
        $data = $request->all();
        $data['nama_guru'] = $user->nama_lengkap;
        
        Guru::create($data);
        return redirect()->back()->with('success', 'Guru berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    { 
        $guru = Guru::findOrFail($id);
        
        $request->validate([
            'nip' => 'required|unique:guru,nip,' . $id . ',guru_id',
            'user_id' => 'required|exists:users,user_id',
            'jenis_kelamin' => 'required|in:L,P',
            'bidang_studi' => 'required',
            'email' => 'required|email|unique:guru,email,' . $id . ',guru_id',
            'no_telp' => 'required',
            'status' => 'required|in:aktif,non_aktif'
        ]);
        
        $user = \App\Models\User::findOrFail($request->user_id);
        $data = $request->all();
        $data['nama_guru'] = $user->nama_lengkap;
        
        $guru->update($data);
        return redirect()->back()->with('success', 'Guru berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        Guru::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Guru berhasil dihapus');
    }
}
