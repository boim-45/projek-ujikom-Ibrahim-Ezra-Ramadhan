<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        
        $user = User::where('username', $request->username)->first();
        
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            
            // Redirect berdasarkan level/role
            switch ($user->level) {
                case 'admin':
                    return redirect('/index');
                case 'kesiswaan':
                    return redirect('/kesiswaan/dashboard');
                case 'bk':
                    return redirect('/bk/dashboard');
                case 'guru':
                    return redirect('/guru/dashboard');
                case 'kepsek':
                    return redirect('/kepsek/dashboard');
                case 'wali':
                    return redirect('/wali/dashboard');
                case 'ortu':
                    return redirect('/ortu/dashboard');
                case 'siswa':
                    return redirect('/siswa/dashboard');
                default:
                    return redirect('/');
            }
        }
        
        return back()->withErrors(['login' => 'Username atau password salah']);
    }
    
    public function logout()
    {
        $user = Auth::user();
        if ($user) {
            $user->update(['last_login' => now()]);
        }
        Auth::logout();
        return redirect('/');
    }
}
