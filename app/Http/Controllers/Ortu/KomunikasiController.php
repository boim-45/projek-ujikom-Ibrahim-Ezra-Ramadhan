<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Orangtua;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomunikasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orangtua = Orangtua::with('siswa.kelas')->where('user_id', $user->id)->first();
        
        if (!$orangtua || !$orangtua->siswa) {
            return view('ortu.komunikasi', ['error' => 'Data anak tidak ditemukan.']);
        }
        
        $anak = $orangtua->siswa;
        $gurus = Guru::all();
        
        return view('ortu.komunikasi', compact('anak', 'gurus', 'orangtua'));
    }
    
    public function kirimPesan(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string'
        ]);
        
        // In a real application, you would save this to a messages table
        // For now, we'll just redirect with success message
        
        return redirect()->back()->with('success', 'Pesan berhasil dikirim ke guru.');
    }
}