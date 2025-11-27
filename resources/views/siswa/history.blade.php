@extends('siswa.layout.siswamain')
@section('content')
<div class="container-fluid">
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    @if(isset($error))
        <div class="alert alert-warning">
            <h5><i class="fas fa-exclamation-triangle"></i> Perhatian!</h5>
            {{ $error }}
        </div>
    @endif
    
    @if(isset($siswa) && $siswa)
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">History {{ $siswa->nama_siswa }}</h1>
    </div>

    <!-- Pelanggaran History -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">Riwayat Pelanggaran</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="pelanggaranTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Poin</th>
                            <th>Guru Pencatat</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggarans as $key => $pelanggaran)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $pelanggaran->created_at->format('d/m/Y') }}</td>
                            <td>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td>
                                <span class="badge badge-danger">{{ $pelanggaran->poin }}</span>
                            </td>
                            <td>{{ $pelanggaran->guruPencatat->nama ?? '-' }}</td>
                            <td>{{ $pelanggaran->keterangan }}</td>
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
                                    <i class="fas fa-info-circle"></i> 
                                    Tidak ada riwayat pelanggaran.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Prestasi History -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Riwayat Prestasi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="prestasiTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis Prestasi</th>
                            <th>Poin</th>
                            <th>Guru Pencatat</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasis as $key => $prestasi)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $prestasi->created_at->format('d/m/Y') }}</td>
                            <td>{{ $prestasi->jenisPrestasi->nama_prestasi }}</td>
                            <td>
                                <span class="badge badge-success">{{ $prestasi->poin }}</span>
                            </td>
                            <td>{{ $prestasi->guruPencatat->nama ?? '-' }}</td>
                            <td>{{ $prestasi->keterangan }}</td>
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
                                    <i class="fas fa-info-circle"></i> 
                                    Tidak ada riwayat prestasi.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Sanksi History -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">Riwayat Sanksi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="sanksiTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pelanggaran</th>
                            <th>Jenis Sanksi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sanksis as $key => $sanksi)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $sanksi->created_at->format('d/m/Y') }}</td>
                            <td>{{ $sanksi->pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td>{{ $sanksi->jenisSanksi->nama_sanksi }}</td>
                            <td>{{ $sanksi->keterangan }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> 
                                    Tidak ada riwayat sanksi.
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
@endsection