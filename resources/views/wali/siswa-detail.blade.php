@extends('wali.layout.walimain')

@section('title', 'Detail Siswa')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Siswa: {{ $siswa->nama_siswa }}</h1>
        <a href="{{ url('/wali/siswa') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Student Info Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Siswa</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>NIS</strong></td>
                            <td>: {{ $siswa->nis }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nama</strong></td>
                            <td>: {{ $siswa->nama_siswa }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kelas</strong></td>
                            <td>: {{ $kelas->nama_kelas }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-6">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                Pelanggaran</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $siswa->pelanggaran->count() }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Prestasi</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $siswa->prestasi->count() }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pelanggaran -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Riwayat Pelanggaran</h6>
                </div>
                <div class="card-body">
                    @forelse($siswa->pelanggaran as $pelanggaran)
                    <div class="card mb-2">
                        <div class="card-body p-3">
                            <h6 class="card-title text-danger">{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</h6>
                            <p class="card-text small">{{ $pelanggaran->keterangan }}</p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ date('d/m/Y', strtotime($pelanggaran->tanggal)) }}</small>
                                <span class="badge badge-warning">{{ $pelanggaran->poin }} poin</span>
                            </div>
                            <small class="text-muted">Dilaporkan oleh: {{ $pelanggaran->guruPencatat->nama_guru }}</small>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-muted">Tidak ada riwayat pelanggaran</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Prestasi -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Riwayat Prestasi</h6>
                </div>
                <div class="card-body">
                    @forelse($siswa->prestasi as $prestasi)
                    <div class="card mb-2">
                        <div class="card-body p-3">
                            <h6 class="card-title text-success">{{ $prestasi->jenisPrestasi->nama_prestasi }}</h6>
                            <p class="card-text small">{{ $prestasi->keterangan }}</p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ date('d/m/Y', strtotime($prestasi->tanggal)) }}</small>
                                <span class="badge badge-info">{{ $prestasi->poin }} poin</span>
                            </div>
                            <small class="text-muted">Dilaporkan oleh: {{ $prestasi->guruPencatat->nama_guru }}</small>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-muted">Tidak ada riwayat prestasi</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection