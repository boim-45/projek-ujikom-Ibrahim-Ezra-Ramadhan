@extends('kepsek.layout.kepsekmain')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-gavel"></i> Monitor Sanksi</h1>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Sanksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSanksi }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-gavel fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Sanksi Tuntas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $sanksiTuntas }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Sedang Dikerjakan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $sanksiDikerjakan }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Terlambat</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $sanksiTerlambat }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sanksi Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Sanksi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Pelanggaran</th>
                            <th>Jenis Sanksi</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sanksis as $key => $sanksi)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $sanksi->pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $sanksi->pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td>{{ $sanksi->jenisSanksi->nama_sanksi }}</td>
                            <td>{{ $sanksi->tanggal_mulai ? $sanksi->tanggal_mulai->format('d/m/Y') : '-' }}</td>
                            <td>{{ $sanksi->tanggal_selesai ? $sanksi->tanggal_selesai->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $sanksi->status == 'Tuntas' ? 'success' : ($sanksi->status == 'Dikerjakan' ? 'primary' : ($sanksi->status == 'Terlambat' ? 'danger' : 'secondary')) }}">
                                    {{ $sanksi->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pelaksanaan Sanksi -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">Riwayat Pelaksanaan Sanksi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Jenis Sanksi</th>
                            <th>Tanggal Pelaksanaan</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelaksanaanSanksis as $key => $pelaksanaan)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $pelaksanaan->sanksi->pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $pelaksanaan->sanksi->jenisSanksi->nama_sanksi }}</td>
                            <td>{{ $pelaksanaan->tanggal_pelaksanaan ? date('d/m/Y', strtotime($pelaksanaan->tanggal_pelaksanaan)) : '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $pelaksanaan->status == 'Tuntas' ? 'success' : ($pelaksanaan->status == 'Dikerjakan' ? 'primary' : ($pelaksanaan->status == 'Terlambat' ? 'danger' : 'secondary')) }}">
                                    {{ $pelaksanaan->status }}
                                </span>
                            </td>
                            <td>{{ Str::limit($pelaksanaan->catatan, 50) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection