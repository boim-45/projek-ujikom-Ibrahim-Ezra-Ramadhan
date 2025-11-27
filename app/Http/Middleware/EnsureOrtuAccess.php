<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Orangtua;

class EnsureOrtuAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        if ($user->level === 'ortu') {
            $orangtua = Orangtua::where('user_id', $user->user_id)->first();
            
            if (!$orangtua || !$orangtua->siswa_id) {
                return redirect('/')->with('error', 'Data anak tidak ditemukan. Silakan hubungi admin.');
            }
        }
        
        return $next($request);
    }
}