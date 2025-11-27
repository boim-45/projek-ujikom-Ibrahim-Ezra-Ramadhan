@extends('kepsek.layout.kepsekmain')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-users"></i> History Semua Siswa</h1>
    </div>

    <!-- All Pelanggaran -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">Semua Pelanggaran Siswa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="pelanggaranTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Poin</th>
                            <th>Guru Pencatat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggarans as $key => $pelanggaran)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $pelanggaran->created_at->format('d/m/Y') }}</td>
                            <td>{{ $pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $pelanggaran->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td><span class="badge badge-danger">{{ $pelanggaran->poin }}</span></td>
                            <td>{{ $pelanggaran->guruPencatat->nama ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : ($pelanggaran->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($pelanggaran->status_verifikasi) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Tidak ada data pelanggaran.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- All Prestasi -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Semua Prestasi Siswa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="prestasiTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Prestasi</th>
                            <th>Poin</th>
                            <th>Guru Pencatat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasis as $key => $prestasi)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $prestasi->created_at->format('d/m/Y') }}</td>
                            <td>{{ $prestasi->siswa->nama_siswa }}</td>
                            <td>{{ $prestasi->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $prestasi->jenisPrestasi->nama_prestasi }}</td>
                            <td><span class="badge badge-success">{{ $prestasi->poin }}</span></td>
                            <td>{{ $prestasi->guruPencatat->nama ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : ($prestasi->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($prestasi->status_verifikasi) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Tidak ada data prestasi.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#pelanggaranTable').DataTable({
        "pageLength": 25,
        "order": [[ 1, "desc" ]]
    });
    
    $('#prestasiTable').DataTable({
        "pageLength": 25,
        "order": [[ 1, "desc" ]]
    });
});
</script>
@endsection