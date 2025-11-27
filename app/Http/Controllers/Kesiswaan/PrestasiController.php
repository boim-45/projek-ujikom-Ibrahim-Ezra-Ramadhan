<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\JenisPrestasi;
use App\Models\TahunAjaran;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrestasiController extends Controller
{
    public function index(Request $request)
    {
        $siswas = Siswa::with('kelas')->get();
        $jenisPrestasiList = JenisPrestasi::all();
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        // Get selected tahun ajaran
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        
        // Filter prestasis by tahun ajaran
        $prestasisQuery = Prestasi::with(['siswa.kelas', 'jenisPrestasi', 'guruPencatat', 'tahunAjaran']);
        
        if ($selectedTahunAjaran) {
            $prestasisQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $prestasis = $prestasisQuery->latest('tanggal')->get();
            
        return view('kesiswaan.prestasi', compact('siswas', 'jenisPrestasiList', 'tahunAjarans', 'prestasis', 'selectedTahunAjaran'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'jenis_prestasi_id' => 'required|exists:jenis_prestasis,jenis_prestasi_id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,tahun_ajaran_id',
            'keterangan' => 'required|string',
            'tingkat' => 'required|in:sekolah,kecamatan,kabupaten,provinsi,nasional,internasional',
            'penghargaan' => 'required|string',
            'tanggal' => 'required|date',
            'bukti_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);
        
        $jenisPrestasi = JenisPrestasi::findOrFail($request->jenis_prestasi_id);
        
        // Get guru_pencatat - only kesiswaan role can add prestasi
        $user = Auth::user();
        if ($user->level !== 'kesiswaan') {
            return redirect()->back()->with('error', 'Hanya role kesiswaan yang dapat mencatat prestasi.');
        }
        
        $guru_pencatat = null;
        if ($user->guru) {
            $guru_pencatat = $user->guru->guru_id;
        } else {
            // Find guru by matching nama_guru with user nama_lengkap
            $guru = Guru::where('nama_guru', $user->nama_lengkap)->first();
            if (!$guru) {
                // Create guru if not exists for kesiswaan role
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
            $guru_pencatat = $guru->guru_id;
        }
        
        $buktiDokumen = null;
        if ($request->hasFile('bukti_dokumen')) {
            $file = $request->file('bukti_dokumen');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti_prestasi'), $filename);
            $buktiDokumen = 'uploads/bukti_prestasi/' . $filename;
        }
        
        Prestasi::create([
            'siswa_id' => $request->siswa_id,
            'jenis_prestasi_id' => $request->jenis_prestasi_id,
            'guru_pencatat' => $guru_pencatat,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'poin' => $jenisPrestasi->poin,
            'keterangan' => $request->keterangan,
            'tingkat' => $request->tingkat,
            'penghargaan' => $request->penghargaan,
            'tanggal' => $request->tanggal,
            'bukti_dokumen' => $buktiDokumen,
            'status_verifikasi' => 'pending'
        ]);
        
        return redirect()->back()->with('success', 'Prestasi berhasil ditambahkan');
    }
}