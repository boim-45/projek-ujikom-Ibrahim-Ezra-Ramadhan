<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Guru;

class UserController extends Controller
{
    public function user()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'nama_lengkap' => 'required',
            'level' => 'required|in:admin,ortu,siswa,wali,kesiswaan,bk,kepsek,guru'
        ]);
        
        $data = $request->all();
        $data['can_verify'] = ($request->level === 'kesiswaan') ? 1 : 0;
        
        User::create($data);
        return redirect()->back()->with('success', 'User berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'username' => 'required|unique:users,username,' . $id . ',user_id',
            'nama_lengkap' => 'required',
            'level' => 'required|in:admin,ortu,siswa,wali,kesiswaan,bk,kepsek,guru'
        ]);
        
        $data = $request->except('password');
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }
        
        $data['can_verify'] = ($request->level === 'kesiswaan') ? 1 : 0;
        
        $user->update($data);
        return redirect()->back()->with('success', 'User berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus');
    }
}
