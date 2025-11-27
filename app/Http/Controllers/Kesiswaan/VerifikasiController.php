<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Guru;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        // Get selected tahun ajaran
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        
        // Filter pelanggaran by tahun ajaran
        $pelanggaranQuery = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat', 'tahunAjaran']);
            
        if ($selectedTahunAjaran) {
            $pelanggaranQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $pelanggaranPending = $pelanggaranQuery->latest('tanggal')->get();
        
        // Filter prestasi by tahun ajaran
        $prestasiQuery = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat', 'tahunAjaran']);
            
        if ($selectedTahunAjaran) {
            $prestasiQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $prestasiPending = $prestasiQuery->latest('tanggal')->get();
            
        return view('kesiswaan.verifikasi', compact('pelanggaranPending', 'prestasiPending', 'tahunAjarans', 'selectedTahunAjaran'));
    }
    
    public function verifikasiPelanggaran(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
            'catatan' => 'nullable|string'
        ]);
        
        $pelanggaran = Pelanggaran::where('pelanggaran_id', $id)->firstOrFail();
        
        // Only kesiswaan role can verify
        $user = Auth::user();
        if ($user->level !== 'kesiswaan') {
            return redirect()->back()->with('error', 'Hanya role kesiswaan yang dapat melakukan verifikasi');
        }
        
        $guru_verifikator = null;
        if ($user->guru) {
            $guru_verifikator = $user->guru->guru_id;
        } else {
            $guru = Guru::where('nama_guru', $user->nama_lengkap)->first();
            if (!$guru) {
                $guru = Guru::create([
                    'nip' => 'KS' . time(),
                    'nama_guru' => $user->nama_lengkap,
                    'jenis_kelamin' => 'L',
                    'bidang_studi' => 'Kesiswaan',
                    'email' => $user->username . '@sekolah.com',
                    'no_telp' => '081234567890',
                    'status' => 'aktif'
                ]);
            }
            $guru_verifikator = $guru->guru_id;
        }
        
        // Store guru_verifikator in session for SanksiObserver
        session(['guru_penanggung_jawab_sanksi' => $guru_verifikator]);
        
        $pelanggaran->update([
            'status_verifikasi' => $request->status,
            'guru_verifikator' => $guru_verifikator,
            'catatan_verifikasi' => $request->catatan
        ]);
        
        return redirect()->back()->with('success', 'Pelanggaran berhasil diverifikasi');
    }
    
    public function verifikasiPrestasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
            'catatan' => 'nullable|string'
        ]);
        
        $prestasi = Prestasi::where('prestasi_id', $id)->firstOrFail();
        
        // Only kesiswaan role can verify
        $user = Auth::user();
        if ($user->level !== 'kesiswaan') {
            return redirect()->back()->with('error', 'Hanya role kesiswaan yang dapat melakukan verifikasi');
        }
        
        $guru_verifikator = null;
        if ($user->guru) {
            $guru_verifikator = $user->guru->guru_id;
        } else {
            $guru = Guru::where('nama_guru', $user->nama_lengkap)->first();
            if (!$guru) {
                $guru = Guru::create([
                    'nip' => 'KS' . time(),
                    'nama_guru' => $user->nama_lengkap,
                    'jenis_kelamin' => 'L',
                    'bidang_studi' => 'Kesiswaan',
                    'email' => $user->username . '@sekolah.com',
                    'no_telp' => '081234567890',
                    'status' => 'aktif'
                ]);
            }
            $guru_verifikator = $guru->guru_id;
        }
        
        $prestasi->update([
            'status_verifikasi' => $request->status,
            'guru_verifikator' => $guru_verifikator
        ]);
        
        return redirect()->back()->with('success', 'Prestasi berhasil diverifikasi');
    }
}