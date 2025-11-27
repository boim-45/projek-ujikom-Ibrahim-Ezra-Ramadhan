<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Models\JenisPelanggaran;
use App\Models\Guru;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;

class PelanggaranController extends Controller
{
    public function pelanggaran(Request $request)
    {
        $user = Auth::user();
        // amazonq-ignore-next-line
        $guru = $user->guru;
        
        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }
        
        $siswas = Siswa::with('kelas')->get();
        $jenisPelanggarans = JenisPelanggaran::all();
        $tahunAjarans = TahunAjaran::orderBy('tahun_ajaran', 'desc')->get();
        
        $selectedTahunAjaran = $request->get('tahun_ajaran_id');
        
        $pelanggaransQuery = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'guruPencatat', 'tahunAjaran'])
            ->where('guru_pencatat', $guru->guru_id);
        
        if ($selectedTahunAjaran) {
            $pelanggaransQuery->where('tahun_ajaran_id', $selectedTahunAjaran);
        }
        
        $pelanggarans = $pelanggaransQuery->latest('tanggal')->get();
        
        return view('guru.pelanggaran', compact('pelanggarans', 'siswas', 'jenisPelanggarans', 'tahunAjarans', 'selectedTahunAjaran'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'jenis_pelanggaran_id' => 'required|exists:jenis_pelanggarans,jenis_pelanggaran_id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,tahun_ajaran_id',
            // amazonq-ignore-next-line
            'keterangan' => 'required|string',
            'tanggal' => 'required|date',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $user = Auth::user();
        $guru = $user->guru;
        
        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }
        
        $jenisPelanggaran = JenisPelanggaran::findOrFail($request->jenis_pelanggaran_id);
        
        $buktiFoto = null;
        if ($request->hasFile('bukti_foto')) {
            $file = $request->file('bukti_foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti_pelanggaran'), $filename);
            $buktiFoto = $filename;
        // amazonq-ignore-next-line
        }
        
        Pelanggaran::create([
            'siswa_id' => $request->siswa_id,
            'jenis_pelanggaran_id' => $request->jenis_pelanggaran_id,
            'guru_pencatat' => $guru->guru_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'poin' => $jenisPelanggaran->poin,
            'keterangan' => $request->keterangan,
            'tanggal' => $request->tanggal,
            'bukti_foto' => $buktiFoto,
            'status_verifikasi' => 'pending'
        ]);
        
        return redirect()->back()->with('success', 'Pelanggaran berhasil ditambahkan');
    }
}
