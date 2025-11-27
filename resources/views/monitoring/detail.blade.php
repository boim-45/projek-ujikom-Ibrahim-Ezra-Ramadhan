@extends(auth()->user()->level === 'kepsek' ? 'kepsek.layout.kepsekmain' : (auth()->user()->level === 'admin' ? 'admin.layout.adminmain' : 'kesiswaan.layout.kesiswaanmain'))
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Monitoring Siswa</h1>
        <a href="{{ route('monitoring.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Monitoring
        </a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Siswa</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Nama:</strong></td>
                            <td>{{ $siswa->nama_siswa }}</td>
                        </tr>
                        <tr>
                            <td><strong>NIS:</strong></td>
                            <td>{{ $siswa->nis }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kelas:</strong></td>
                            <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total Poin:</strong></td>
                            <td>
                                <span class="badge badge-{{ $totalPoin > 50 ? 'danger' : ($totalPoin > 30 ? 'warning' : ($totalPoin > 15 ? 'info' : 'success')) }} badge-lg">
                                    {{ $totalPoin }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <span class="badge badge-{{ $status == 'Sangat Berat' ? 'danger' : ($status == 'Berat' ? 'warning' : ($status == 'Sedang' ? 'info' : 'success')) }} badge-lg">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Pelanggaran</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Pelanggaran</th>
                                    <th>Poin</th>
                                    <th>Guru Pencatat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswa->pelanggaran as $pelanggaran)
                                <tr>
                                    <td>{{ $pelanggaran->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                                    <td>
                                        <span class="badge badge-warning">{{ $pelanggaran->poin }}</span>
                                    </td>
                                    <td>{{ $pelanggaran->guruPencatat->nama ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : ($pelanggaran->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                            {{ $pelanggaran->status_verifikasi }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada pelanggaran</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Monitoring Prestasi -->
            @if($siswa->prestasi->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Monitoring Prestasi</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Prestasi</th>
                                    <th>Poin</th>
                                    <th>Tingkat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswa->prestasi as $prestasi)
                                <tr>
                                    <td>{{ $prestasi->tanggal ? $prestasi->tanggal->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $prestasi->jenisPrestasi->nama_prestasi ?? '-' }}</td>
                                    <td><span class="badge badge-success">{{ $prestasi->poin }}</span></td>
                                    <td>{{ $prestasi->tingkat ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : 'warning' }}">
                                            {{ $prestasi->status_verifikasi }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Monitoring Sanksi -->
            @if($sanksis->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Monitoring Sanksi</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Pelanggaran</th>
                                    <th>Jenis Sanksi</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sanksis as $sanksi)
                                <tr>
                                    <td>{{ $sanksi->pelanggaran->jenisPelanggaran->nama_pelanggaran ?? '-' }}</td>
                                    <td>{{ $sanksi->jenisSanksi->nama_sanksi ?? '-' }}</td>
                                    <td>{{ $sanksi->deskripsi ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $sanksi->status == 'selesai' ? 'success' : 'warning' }}">
                                            {{ $sanksi->status ?? 'pending' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Monitoring Pelaksanaan Sanksi -->
            @if($pelaksanaanSanksis->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Monitoring Pelaksanaan Sanksi</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Sanksi</th>
                                    <th>Tanggal Pelaksanaan</th>
                                    <th>Guru Pengawas</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pelaksanaanSanksis as $pelaksanaan)
                                <tr>
                                    <td>{{ $pelaksanaan->sanksi->jenisSanksi->nama_sanksi ?? '-' }}</td>
                                    <td>{{ $pelaksanaan->tanggal_pelaksanaan ? $pelaksanaan->tanggal_pelaksanaan->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $pelaksanaan->guruPengawas->nama_guru ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $pelaksanaan->status == 'selesai' ? 'success' : 'warning' }}">
                                            {{ $pelaksanaan->status ?? 'pending' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Monitoring Bimbingan Konseling -->
            @if($siswa->bimbinganKonseling->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">Monitoring Bimbingan Konseling</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Guru Konselor</th>
                                    <th>Jenis Bimbingan</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswa->bimbinganKonseling as $bk)
                                <tr>
                                    <td>{{ $bk->tanggal_bimbingan ? $bk->tanggal_bimbingan->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $bk->guruKonselor->nama_guru ?? '-' }}</td>
                                    <td>{{ $bk->jenis_bimbingan ?? '-' }}</td>
                                    <td>{{ Str::limit($bk->catatan ?? '-', 50) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Catatan Monitoring Pelanggaran -->
            @if($monitoring->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Catatan Monitoring Pelanggaran</h6>
                </div>
                <div class="card-body">
                    @foreach($monitoring as $note)
                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <strong>{{ $note->guru->nama ?? 'Admin' }}</strong>
                                <small class="text-muted ml-2">{{ $note->created_at->format('d/m/Y H:i') }}</small>
                                <p class="mb-0 mt-2">{{ $note->catatan }}</p>
                                <small class="text-muted">Pelanggaran: {{ $note->pelanggaran->jenisPelanggaran->nama_pelanggaran }}</small>
                            </div>
                            @if(auth()->user()->level === 'kepsek')
                            <form method="POST" action="{{ route('monitoring.delete-catatan', $note->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus catatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal untuk tambah catatan -->
@foreach($siswa->pelanggaran as $pelanggaran)
<div class="modal fade" id="catatanModal{{ $pelanggaran->pelanggaran_id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('monitoring.add-catatan', $pelanggaran->pelanggaran_id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Catatan Monitoring</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pelanggaran:</label>
                        <p class="form-control-static">{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</p>
                    </div>
                    <div class="form-group">
                        <label for="catatan">Catatan:</label>
                        <textarea name="catatan" id="catatan" class="form-control" rows="4" required placeholder="Masukkan catatan monitoring..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Catatan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection