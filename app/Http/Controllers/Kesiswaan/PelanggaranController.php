<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Models\JenisPelanggaran;
use App\Models\TahunAjaran;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelanggaranController extends Controller
{
    public function index(Request $request)
    {
        $siswas = Siswa::with('kelas')->get();
        $jenisPelanggarans = JenisPelanggaran::all();
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        // Get selected tahun ajaran
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        
        // Filter pelanggarans by tahun ajaran and guru_pencatat
        $pelanggaransQuery = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat', 'tahunAjaran']);
        
        // Filter by guru_pencatat for kesiswaan role
        $user = Auth::user();
        $guruId = null;
        
        if ($user->guru_id) {
            $guruId = $user->guru_id;
        } else {
            // Find guru by matching nama_guru with user nama_lengkap
            $guru = Guru::where('nama_guru', $user->nama_lengkap)->first();
            if ($guru) {
                $guruId = $guru->guru_id;
            }
        }
        
        if ($guruId) {
            $pelanggaransQuery->where('guru_pencatat', $guruId);
        }
        
        if ($selectedTahunAjaran) {
            $pelanggaransQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $pelanggarans = $pelanggaransQuery->latest('tanggal')->get();
            
        return view('kesiswaan.pelanggaran', compact('siswas', 'jenisPelanggarans', 'tahunAjarans', 'pelanggarans', 'selectedTahunAjaran'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'jenis_pelanggaran_id' => 'required|exists:jenis_pelanggarans,jenis_pelanggaran_id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,tahun_ajaran_id',
            'keterangan' => 'required|string',
            'tanggal' => 'required|date',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $jenisPelanggaran = JenisPelanggaran::findOrFail($request->jenis_pelanggaran_id);
        
        // Get guru_pencatat based on user role
        $user = Auth::user();
        $guru_pencatat = null;
        
        if (in_array($user->level, ['kesiswaan', 'guru', 'wali'])) {
            if ($user->guru) {
                $guru_pencatat = $user->guru->guru_id;
            } else {
                // Find guru by matching nama_guru with user nama_lengkap
                $guru = Guru::where('nama_guru', $user->nama_lengkap)->first();
                if (!$guru) {
                    // Create guru if not exists for kesiswaan role
                    if ($user->level === 'kesiswaan') {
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
                }
                $guru_pencatat = $guru ? $guru->guru_id : null;
                
                if (!$guru_pencatat) {
                    return redirect()->back()->with('error', 'Data guru tidak ditemukan. Silakan hubungi admin.');
                }
            }
        } else {
            return redirect()->back()->with('error', 'Hanya guru, wali kelas, dan kesiswaan yang dapat mencatat pelanggaran.');
        }
        
        $bukti_foto = null;
        if ($request->hasFile('bukti_foto')) {
            $file = $request->file('bukti_foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti_pelanggaran'), $filename);
            $bukti_foto = $filename;
        }
        
        Pelanggaran::create([
            'siswa_id' => $request->siswa_id,
            'jenis_pelanggaran_id' => $request->jenis_pelanggaran_id,
            'guru_pencatat' => $guru_pencatat,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'poin' => $jenisPelanggaran->poin,
            'keterangan' => $request->keterangan,
            'tanggal' => $request->tanggal,
            'bukti_foto' => $bukti_foto,
            'status_verifikasi' => 'pending'
        ]);
        
        return redirect()->back()->with('success', 'Pelanggaran berhasil ditambahkan');
    }
}