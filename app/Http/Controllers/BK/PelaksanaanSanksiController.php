<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\Sanksi;
use App\Models\PelaksanaanSanksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelaksanaanSanksiController extends Controller
{
    public function index()
    {
        $sanksis = Sanksi::with(['pelanggaran.siswa.kelas', 'pelaksanaanSanksi'])
            ->whereIn('status', ['direncanakan', 'proses'])
            ->latest('tanggal_mulai')
            ->get();
        
        return view('bk.sanksi', compact('sanksis'));
    }
    
    public function show($id)
    {
        $sanksi = Sanksi::with(['pelanggaran.siswa.kelas', 'pelaksanaanSanksi.guruPengawas'])
            ->findOrFail($id);
        
        return view('bk.sanksi_detail', compact('sanksi'));
    }
    
    public function updatePelaksanaan(Request $request, $id)
    {
        $request->validate([
            'tanggal_pelaksanaan' => 'required|date',
            'deskripsi_pelaksanaan' => 'required|string',
            'status' => 'required|in:terjadwal,proses,tuntas,dijadwal_ulang',
            'catatan' => 'nullable|string',
            'bukti_pelaksanaan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $pelaksanaan = PelaksanaanSanksi::findOrFail($id);
        
        $user = Auth::user();
        // Get guru_id from BK user
        if ($user->guru) {
            $guru_pengawas = $user->guru->guru_id;
        } else {
            $guru = \App\Models\Guru::where('nama_guru', $user->nama_lengkap)->first();
            if (!$guru) {
                $guru = \App\Models\Guru::create([
                    'nip' => 'BK' . time(),
                    'nama_guru' => $user->nama_lengkap,
                    'jenis_kelamin' => 'L',
                    'bidang_studi' => 'Bimbingan Konseling',
                    'email' => $user->username . '@sekolah.com',
                    'no_telp' => '081234567890',
                    'status' => 'aktif'
                ]);
            }
            $guru_pengawas = $guru->guru_id;
        }
        
        $bukti = $pelaksanaan->bukti_pelaksanaan;
        if ($request->hasFile('bukti_pelaksanaan')) {
            $file = $request->file('bukti_pelaksanaan');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti_sanksi'), $filename);
            $bukti = $filename;
        }
        
        $pelaksanaan->update([
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'deskripsi_pelaksanaan' => $request->deskripsi_pelaksanaan,
            'status' => $request->status,
            'catatan' => $request->catatan,
            'bukti_pelaksanaan' => $bukti,
            'guru_pengawas' => $guru_pengawas
        ]);
        
        // Update status sanksi
        $this->updateStatusSanksi($pelaksanaan->sanksi_id);
        
        return redirect()->back()->with('success', 'Pelaksanaan sanksi berhasil diupdate');
    }
    
    public function storePelaksanaan(Request $request, $sanksi_id)
    {
        $request->validate([
            'tanggal_pelaksanaan' => 'required|date',
            'deskripsi_pelaksanaan' => 'required|string',
            'status' => 'required|in:terjadwal,proses,tuntas,dijadwal_ulang',
            'catatan' => 'nullable|string',
            'bukti_pelaksanaan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $user = Auth::user();
        // Get guru_id from BK user
        if ($user->guru) {
            $guru_pengawas = $user->guru->guru_id;
        } else {
            $guru = \App\Models\Guru::where('nama_guru', $user->nama_lengkap)->first();
            if (!$guru) {
                $guru = \App\Models\Guru::create([
                    'nip' => 'BK' . time(),
                    'nama_guru' => $user->nama_lengkap,
                    'jenis_kelamin' => 'L',
                    'bidang_studi' => 'Bimbingan Konseling',
                    'email' => $user->username . '@sekolah.com',
                    'no_telp' => '081234567890',
                    'status' => 'aktif'
                ]);
            }
            $guru_pengawas = $guru->guru_id;
        }
        
        $bukti = null;
        if ($request->hasFile('bukti_pelaksanaan')) {
            $file = $request->file('bukti_pelaksanaan');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti_sanksi'), $filename);
            $bukti = $filename;
        }
        
        PelaksanaanSanksi::create([
            'sanksi_id' => $sanksi_id,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'deskripsi_pelaksanaan' => $request->deskripsi_pelaksanaan,
            'status' => $request->status,
            'catatan' => $request->catatan,
            'bukti_pelaksanaan' => $bukti,
            'guru_pengawas' => $guru_pengawas
        ]);
        
        // Update status sanksi
        $this->updateStatusSanksi($sanksi_id);
        
        return redirect()->back()->with('success', 'Pelaksanaan sanksi berhasil ditambahkan');
    }
    
    private function updateStatusSanksi($sanksi_id)
    {
        $sanksi = Sanksi::findOrFail($sanksi_id);
        $pelaksanaans = PelaksanaanSanksi::where('sanksi_id', $sanksi_id)->get();
        
        // Cek apakah semua pelaksanaan tuntas
        $semuaTuntas = $pelaksanaans->every(function($p) {
            return $p->status === 'tuntas';
        });
        
        if ($semuaTuntas && $pelaksanaans->count() > 0) {
            $sanksi->update(['status' => 'selesai']);
        } else {
            $adaProses = $pelaksanaans->contains(function($p) {
                return $p->status === 'proses';
            });
            if ($adaProses) {
                $sanksi->update(['status' => 'proses']);
            }
        }
    }
}
