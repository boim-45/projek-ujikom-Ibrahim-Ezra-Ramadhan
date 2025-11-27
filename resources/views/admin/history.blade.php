@extends('admin.layout.adminmain')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-history"></i> History Saya</h1>
    </div>

    <!-- Pelanggaran yang Saya Catat -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">Pelanggaran yang Saya Catat</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Poin</th>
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
                            <td>
                                <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : ($pelanggaran->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($pelanggaran->status_verifikasi) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Belum ada pelanggaran yang dicatat.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Prestasi yang Saya Catat -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Prestasi yang Saya Catat</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Prestasi</th>
                            <th>Poin</th>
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
                            <td>
                                <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : ($prestasi->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($prestasi->status_verifikasi) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Belum ada prestasi yang dicatat.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bimbingan yang Saya Lakukan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">Bimbingan yang Saya Lakukan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Bimbingan</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bimbingans as $key => $bimbingan)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $bimbingan->created_at->format('d/m/Y') }}</td>
                            <td>{{ $bimbingan->siswa->nama_siswa }}</td>
                            <td>{{ $bimbingan->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $bimbingan->jenis_bimbingan }}</td>
                            <td>{{ Str::limit($bimbingan->catatan, 50) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Belum ada bimbingan yang dilakukan.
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
@endsection