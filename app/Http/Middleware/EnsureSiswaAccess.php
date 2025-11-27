<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureSiswaAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        // Check if user is siswa and has siswa_id
        if ($user->level === 'siswa' && !$user->siswa_id) {
            // Try to find and link siswa_id based on username (NIS)
            $siswa = \App\Models\Siswa::where('nis', $user->username)->first();
            
            if ($siswa) {
                $user->siswa_id = $siswa->siswa_id;
                $user->save();
            }
        }
        
        return $next($request);
    }
}