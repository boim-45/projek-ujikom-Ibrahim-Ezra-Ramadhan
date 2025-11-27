<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Orangtua;
use App\Models\Kelas;

class ValidateMessageAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $receiverId = $request->input('receiver_id');
        
        if (!$receiverId) {
            return $next($request);
        }
        
        $receiver = User::find($receiverId);
        
        if (!$receiver) {
            return back()->with('error', 'Penerima pesan tidak ditemukan.');
        }
        
        // Validate communication rules
        if ($user->level === 'ortu') {
            // Ortu can only message guru and wali
            if (!in_array($receiver->level, ['guru', 'wali'])) {
                return back()->with('error', 'Anda hanya dapat mengirim pesan ke guru atau wali kelas.');
            }
        } elseif (in_array($user->level, ['guru', 'wali'])) {
            // Guru and wali can only message ortu
            if ($receiver->level !== 'ortu') {
                return back()->with('error', 'Anda hanya dapat mengirim pesan ke orang tua siswa.');
            }
        }
        
        return $next($request);
    }
}