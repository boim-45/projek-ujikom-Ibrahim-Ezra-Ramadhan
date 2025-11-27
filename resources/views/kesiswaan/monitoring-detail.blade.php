@extends('kesiswaan.layout.kesiswaanmain')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <!-- Info Siswa -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Monitoring - {{ $siswa->nama_siswa }}</h6>
                </div>
                <div class="col-md-6">
                    <form method="GET" action="{{ route('kesiswaan.monitoring.show', $siswa->siswa_id) }}" id="filterForm">
                        <select name="tahun_ajaran_id" class="form-control" onchange="document.getElementById('filterForm').submit()">
                            <option value="">Semua Tahun Ajaran</option>
                            @foreach($tahunAjarans as $tahun)
                                <option value="{{ $tahun->tahun_ajaran_id }}" {{ $selectedTahunAjaran == $tahun->tahun_ajaran_id ? 'selected' : '' }}>
                                    {{ $tahun->tahun_ajaran }} - {{ $tahun->semester }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>NIS</strong></td>
                            <td>:</td>
                            <td>{{ $siswa->nis }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nama</strong></td>
                            <td>:</td>
                            <td>{{ $siswa->nama_siswa }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kelas</strong></td>
                            <td>:</td>
                            <td>{{ $siswa->kelas->nama_kelas }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-left-danger">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Pelanggaran</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pelanggarans->count() }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-left-success">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Prestasi</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $prestasis->count() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pelanggaran -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Pelanggaran ({{ $pelanggarans->count() }} data)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Poin</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggarans as $index => $pelanggaran)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td><span class="badge badge-danger">{{ $pelanggaran->poin }}</span></td>
                            <td>{{ $pelanggaran->tanggal->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : ($pelanggaran->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($pelanggaran->status_verifikasi) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm" onclick="addCatatan({{ $pelanggaran->pelanggaran_id }})">
                                    <i class="fas fa-plus"></i> Catatan
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data pelanggaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Prestasi -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Prestasi ({{ $prestasis->count() }} data)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Prestasi</th>
                            <th>Tingkat</th>
                            <th>Poin</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasis as $index => $prestasi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $prestasi->jenisPrestasi->nama_prestasi }}</td>
                            <td><span class="badge badge-info">{{ ucfirst($prestasi->tingkat) }}</span></td>
                            <td><span class="badge badge-success">{{ $prestasi->poin }}</span></td>
                            <td>{{ $prestasi->tanggal->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : ($prestasi->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($prestasi->status_verifikasi) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data prestasi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Catatan Monitoring -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Catatan Monitoring ({{ $monitorings->count() }} data)</h6>
        </div>
        <div class="card-body">
            @forelse($monitorings as $monitoring)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">{{ $monitoring->pelanggaran->jenisPelanggaran->nama_pelanggaran }}</h6>
                            <p class="card-text">{{ $monitoring->catatan }}</p>
                            <small class="text-muted">{{ $monitoring->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <div>
                            <form method="POST" action="{{ route('kesiswaan.monitoring.delete-catatan', $monitoring->monitoring_id) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus catatan ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center">Belum ada catatan monitoring</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal Tambah Catatan -->
<div class="modal fade" id="catatanModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Catatan Monitoring</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="catatanForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control" rows="4" required placeholder="Masukkan catatan monitoring..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addCatatan(pelanggaranId) {
    const form = document.getElementById('catatanForm');
    form.action = `/kesiswaan/monitoring/catatan/${pelanggaranId}`;
    $('#catatanModal').modal('show');
}
</script>
@endsection