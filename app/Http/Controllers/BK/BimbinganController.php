<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\BimbinganKonseling;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BimbinganController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $siswas = Siswa::with('kelas')->get();
        // Get guru_id from logged-in BK user
        $guruKonselor = $user->guru_id;
        
        if (!$guruKonselor) {
            $guru = \App\Models\Guru::where('nama_guru', 'LIKE', '%' . $user->username . '%')
                ->orWhere('nama_guru', 'LIKE', '%' . $user->nama_lengkap . '%')
                ->first();
            $guruKonselor = $guru ? $guru->guru_id : 1;
        }
        
        // Get all bimbingan data (not filtered by guru_konselor)
        $bimbingans = BimbinganKonseling::with(['siswa.kelas', 'guruKonselor'])
            ->orderBy('tanggal_konseling', 'desc')
            ->get();
            
        return view('bk.bimbingan', compact('siswas', 'bimbingans'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'jenis_layanan' => 'required|string',
            'topik' => 'required|string',
            'keluhan_masalah' => 'required|string',
            'tindakan_solusi' => 'required|string',
            'status' => 'required|string',
            'tanggal_konseling' => 'required|date'
        ]);
        
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status_aktif', true)->first();
        
        // Get guru_id from logged-in BK user
        $user = Auth::user();
        $guruKonselor = $user->guru_id;
        
        if (!$guruKonselor) {
            // Find or create guru record for BK user
            $guru = \App\Models\Guru::where('user_id', $user->user_id)->first();
            if (!$guru) {
                // Create guru record for BK user if doesn't exist
                $guru = \App\Models\Guru::create([
                    'user_id' => $user->user_id,
                    'nip' => $user->username,
                    'nama_guru' => $user->nama_lengkap,
                    'jenis_kelamin' => 'L',
                    'bidang_studi' => 'Bimbingan Konseling',
                    'email' => $user->username . '@school.edu',
                    'no_telp' => '-',
                    'status' => 'aktif'
                ]);
            }
            $guruKonselor = $guru->guru_id;
        }
        
        BimbinganKonseling::create([
            'siswa_id' => $request->siswa_id,
            'guru_konselor' => $guruKonselor,
            'tahun_ajaran_id' => $tahunAjaranAktif ? $tahunAjaranAktif->tahun_ajaran_id : 1,
            'jenis_layanan' => $request->jenis_layanan,
            'topik' => $request->topik,
            'keluhan_masalah' => $request->keluhan_masalah,
            'tindakan_solusi' => $request->tindakan_solusi,
            'status' => $request->status,
            'tanggal_konseling' => $request->tanggal_konseling
        ]);
        
        return redirect()->back()->with('success', 'Data bimbingan berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        // Get guru_id from logged-in BK user
        $user = Auth::user();
        $guruKonselor = $user->guru_id;
        
        if (!$guruKonselor) {
            $guru = \App\Models\Guru::where('nama_guru', 'LIKE', '%' . $user->username . '%')
                ->orWhere('nama_guru', 'LIKE', '%' . $user->nama_lengkap . '%')
                ->first();
            $guruKonselor = $guru ? $guru->guru_id : 1;
        }
        
        $bimbingan = BimbinganKonseling::where('bk_id', $id)->firstOrFail();
            
        $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'jenis_layanan' => 'required|string',
            'topik' => 'required|string',
            'keluhan_masalah' => 'required|string',
            'tindakan_solusi' => 'required|string',
            'status' => 'required|string',
            'tanggal_konseling' => 'required|date'
        ]);
        
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status_aktif', true)->first();
        
        $bimbingan->update([
            'siswa_id' => $request->siswa_id,
            'tahun_ajaran_id' => $tahunAjaranAktif ? $tahunAjaranAktif->tahun_ajaran_id : 1,
            'jenis_layanan' => $request->jenis_layanan,
            'topik' => $request->topik,
            'keluhan_masalah' => $request->keluhan_masalah,
            'tindakan_solusi' => $request->tindakan_solusi,
            'status' => $request->status,
            'tanggal_konseling' => $request->tanggal_konseling
        ]);
        
        return redirect()->back()->with('success', 'Data bimbingan berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        // Get guru_id from logged-in BK user
        $user = Auth::user();
        $guruKonselor = $user->guru_id;
        
        if (!$guruKonselor) {
            $guru = \App\Models\Guru::where('nama_guru', 'LIKE', '%' . $user->username . '%')
                ->orWhere('nama_guru', 'LIKE', '%' . $user->nama_lengkap . '%')
                ->first();
            $guruKonselor = $guru ? $guru->guru_id : 1;
        }
        
        BimbinganKonseling::where('bk_id', $id)->firstOrFail()->delete();
            
        return redirect()->back()->with('success', 'Data bimbingan berhasil dihapus');
    }
}