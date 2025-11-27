@extends('siswa.layout.siswamain')
@section('content')
<div class="container-fluid">
    @if(isset($error))
        <div class="alert alert-warning">{{ $error }}</div>
    @else
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-trophy"></i> Riwayat Prestasi</h1>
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
                    <h6 class="font-weight-bold text-primary">Statistik</h6>
                    <p class="mb-1"><strong>Total Prestasi:</strong> {{ $prestasis->count() }}</p>
                    <p class="mb-0"><strong>Prestasi Terverifikasi:</strong> {{ $prestasis->where('status_verifikasi', 'verified')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="card border-left-success shadow mb-4">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Poin Prestasi</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPoin }} Poin</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-trophy fa-2x text-gray-300"></i>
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
                    <form method="GET" action="{{ route('siswa.achievement') }}" id="filterForm">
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

    <!-- Achievement History -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Daftar Prestasi ({{ $prestasis->count() }} data)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis Prestasi</th>
                            <th>Tingkat</th>
                            <th>Penghargaan</th>
                            <th>Poin</th>
                            <th>Guru Pencatat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasis as $key => $prestasi)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $prestasi->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $prestasi->jenisPrestasi->nama_prestasi }}</td>
                            <td>
                                <span class="badge badge-info">{{ ucfirst($prestasi->tingkat) }}</span>
                            </td>
                            <td>{{ $prestasi->penghargaan }}</td>
                            <td>
                                <span class="badge badge-success">{{ $prestasi->poin }}</span>
                            </td>
                            <td>{{ $prestasi->guruPencatat->nama_guru ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : ($prestasi->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($prestasi->status_verifikasi) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm" onclick="showDetail('{{ $prestasi->jenisPrestasi->nama_prestasi }}', '{{ $prestasi->tingkat }}', '{{ $prestasi->penghargaan }}', '{{ $prestasi->keterangan }}', '{{ $prestasi->tanggal->format('d/m/Y') }}', '{{ $prestasi->guruPencatat->nama_guru ?? '-' }}', '{{ $prestasi->bukti_dokumen }}')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Belum ada riwayat prestasi. Terus berprestasi!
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

<!-- Modal Detail -->
<div class="modal fade" id="detailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Prestasi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Jenis Prestasi</strong></td>
                        <td>:</td>
                        <td id="detailJenis"></td>
                    </tr>
                    <tr>
                        <td><strong>Tingkat</strong></td>
                        <td>:</td>
                        <td id="detailTingkat"></td>
                    </tr>
                    <tr>
                        <td><strong>Penghargaan</strong></td>
                        <td>:</td>
                        <td id="detailPenghargaan"></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal</strong></td>
                        <td>:</td>
                        <td id="detailTanggal"></td>
                    </tr>
                    <tr>
                        <td><strong>Guru Pencatat</strong></td>
                        <td>:</td>
                        <td id="detailGuru"></td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td>:</td>
                        <td id="detailKeterangan"></td>
                    </tr>
                    <tr id="buktiRow" style="display: none;">
                        <td><strong>Bukti Dokumen</strong></td>
                        <td>:</td>
                        <td><a id="detailBukti" href="" target="_blank" class="btn btn-sm btn-primary"><i class="fas fa-download"></i> Download</a></td>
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
function showDetail(jenis, tingkat, penghargaan, keterangan, tanggal, guru, bukti) {
    document.getElementById('detailJenis').textContent = jenis;
    document.getElementById('detailTingkat').textContent = tingkat.charAt(0).toUpperCase() + tingkat.slice(1);
    document.getElementById('detailPenghargaan').textContent = penghargaan;
    document.getElementById('detailTanggal').textContent = tanggal;
    document.getElementById('detailGuru').textContent = guru;
    document.getElementById('detailKeterangan').textContent = keterangan;
    
    if (bukti) {
        document.getElementById('detailBukti').href = '/uploads/bukti_prestasi/' + bukti;
        document.getElementById('buktiRow').style.display = 'table-row';
    } else {
        document.getElementById('buktiRow').style.display = 'none';
    }
    
    $('#detailModal').modal('show');
}
</script>
@endsection