@extends('siswa.layout.siswamain')
@section('content')
<div class="container-fluid">
    @if(isset($error))
        <div class="alert alert-warning">{{ $error }}</div>
    @else
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-gavel"></i> Progres Sanksi</h1>
    </div>
    
    <!-- Info Siswa -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="font-weight-bold text-primary">Informasi Siswa</h6>
                    <p class="mb-1"><strong>Nama:</strong> {{ $siswa->nama_siswa }}</p>
                    <p class="mb-1"><strong>NIS:</strong> {{ $siswa->nis }}</p>
                    <p class="mb-0"><strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="font-weight-bold text-primary">Statistik Sanksi</h6>
                    <p class="mb-1"><strong>Total Sanksi:</strong> {{ $sanksis->count() }}</p>
                    <p class="mb-1"><strong>Sanksi Aktif:</strong> {{ $sanksis->where('status', 'dikerjakan')->count() }}</p>
                    <p class="mb-0"><strong>Sanksi Selesai:</strong> {{ $sanksis->where('status', 'selesai')->count() }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filter Tahun Ajaran -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Riwayat</h6>
                </div>
                <div class="col-md-6">
                    <form method="GET" action="{{ route('siswa.sanction') }}" id="filterForm">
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
    </div>

    <!-- Sanksi yang Diberikan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">Sanksi yang Diberikan ({{ $sanksis->count() }} data)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Jenis Sanksi</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th>Guru Penanggung Jawab</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sanksis as $key => $sanksi)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $sanksi->pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td>{{ $sanksi->jenis_sanksi }}</td>
                            <td>{{ $sanksi->tanggal_mulai ? $sanksi->tanggal_mulai->format('d/m/Y') : '-' }}</td>
                            <td>{{ $sanksi->tanggal_selesai ? $sanksi->tanggal_selesai->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $sanksi->status == 'selesai' ? 'success' : ($sanksi->status == 'dikerjakan' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($sanksi->status) }}
                                </span>
                            </td>
                            <td>{{ $sanksi->guruPenanggungJawab->nama_guru ?? '-' }}</td>
                            <td>
                                <button class="btn btn-info btn-sm" onclick="showSanksiDetail('{{ $sanksi->jenis_sanksi }}', '{{ $sanksi->deskripsi_sanksi }}', '{{ $sanksi->tanggal_mulai ? $sanksi->tanggal_mulai->format('d/m/Y') : '-' }}', '{{ $sanksi->tanggal_selesai ? $sanksi->tanggal_selesai->format('d/m/Y') : '-' }}', '{{ $sanksi->catatan_pelaksanaan }}')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="alert alert-success mb-0">
                                    <i class="fas fa-check-circle"></i> Tidak ada sanksi yang diberikan. Pertahankan!
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pelaksanaan Sanksi -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">Progres Pelaksanaan Sanksi ({{ $pelaksanaanSanksis->count() }} data)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Pelaksanaan</th>
                            <th>Jenis Sanksi</th>
                            <th>Deskripsi Pelaksanaan</th>
                            <th>Status</th>
                            <th>Guru Pengawas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelaksanaanSanksis as $key => $pelaksanaan)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $pelaksanaan->tanggal_pelaksanaan ? $pelaksanaan->tanggal_pelaksanaan->format('d/m/Y') : '-' }}</td>
                            <td>{{ $pelaksanaan->sanksi->jenis_sanksi }}</td>
                            <td>{{ $pelaksanaan->deskripsi_pelaksanaan }}</td>
                            <td>
                                <span class="badge badge-{{ $pelaksanaan->status == 'selesai' ? 'success' : ($pelaksanaan->status == 'sedang_dilaksanakan' ? 'warning' : 'secondary') }}">
                                    {{ str_replace('_', ' ', ucfirst($pelaksanaan->status)) }}
                                </span>
                            </td>
                            <td>{{ $pelaksanaan->guruPengawas->nama_guru ?? '-' }}</td>
                            <td>
                                <button class="btn btn-info btn-sm" onclick="showPelaksanaanDetail('{{ $pelaksanaan->sanksi->jenis_sanksi }}', '{{ $pelaksanaan->deskripsi_pelaksanaan }}', '{{ $pelaksanaan->tanggal_pelaksanaan ? $pelaksanaan->tanggal_pelaksanaan->format('d/m/Y') : '-' }}', '{{ $pelaksanaan->catatan }}', '{{ $pelaksanaan->bukti_pelaksanaan }}')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Belum ada pelaksanaan sanksi yang tercatat
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal Detail Sanksi -->
<div class="modal fade" id="sanksiDetailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Sanksi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Jenis Sanksi</strong></td>
                        <td>:</td>
                        <td id="sanksiJenis"></td>
                    </tr>
                    <tr>
                        <td><strong>Deskripsi</strong></td>
                        <td>:</td>
                        <td id="sanksiDeskripsi"></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Mulai</strong></td>
                        <td>:</td>
                        <td id="sanksiTanggalMulai"></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Selesai</strong></td>
                        <td>:</td>
                        <td id="sanksiTanggalSelesai"></td>
                    </tr>
                    <tr>
                        <td><strong>Catatan</strong></td>
                        <td>:</td>
                        <td id="sanksiCatatan"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pelaksanaan -->
<div class="modal fade" id="pelaksanaanDetailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pelaksanaan Sanksi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Jenis Sanksi</strong></td>
                        <td>:</td>
                        <td id="pelaksanaanJenis"></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Pelaksanaan</strong></td>
                        <td>:</td>
                        <td id="pelaksanaanTanggal"></td>
                    </tr>
                    <tr>
                        <td><strong>Deskripsi Pelaksanaan</strong></td>
                        <td>:</td>
                        <td id="pelaksanaanDeskripsi"></td>
                    </tr>
                    <tr>
                        <td><strong>Catatan</strong></td>
                        <td>:</td>
                        <td id="pelaksanaanCatatan"></td>
                    </tr>
                    <tr id="buktiBaris" style="display: none;">
                        <td><strong>Bukti Pelaksanaan</strong></td>
                        <td>:</td>
                        <td><img id="pelaksanaanBukti" src="" alt="Bukti" style="max-width: 300px;"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showSanksiDetail(jenis, deskripsi, tanggalMulai, tanggalSelesai, catatan) {
    document.getElementById('sanksiJenis').textContent = jenis;
    document.getElementById('sanksiDeskripsi').textContent = deskripsi;
    document.getElementById('sanksiTanggalMulai').textContent = tanggalMulai;
    document.getElementById('sanksiTanggalSelesai').textContent = tanggalSelesai;
    document.getElementById('sanksiCatatan').textContent = catatan || 'Tidak ada catatan';
    
    $('#sanksiDetailModal').modal('show');
}

function showPelaksanaanDetail(jenis, deskripsi, tanggal, catatan, bukti) {
    document.getElementById('pelaksanaanJenis').textContent = jenis;
    document.getElementById('pelaksanaanTanggal').textContent = tanggal;
    document.getElementById('pelaksanaanDeskripsi').textContent = deskripsi;
    document.getElementById('pelaksanaanCatatan').textContent = catatan || 'Tidak ada catatan';
    
    if (bukti) {
        document.getElementById('pelaksanaanBukti').src = '/uploads/bukti_sanksi/' + bukti;
        document.getElementById('buktiBaris').style.display = 'table-row';
    } else {
        document.getElementById('buktiBaris').style.display = 'none';
    }
    
    $('#pelaksanaanDetailModal').modal('show');
}
</script>
@endsection