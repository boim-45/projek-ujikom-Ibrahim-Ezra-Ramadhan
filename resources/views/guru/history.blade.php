@extends('guru.layout.gurumain')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">History Data Saya</h1>
    </div>

    <!-- Pelanggaran Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pelanggaran yang Saya Catat</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Poin</th>
                            <th>Tanggal</th>
                            <th>Status Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggarans as $key => $p)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $p->siswa->nama_siswa ?? '-' }}</td>
                            <td>{{ $p->jenisPelanggaran->nama_pelanggaran ?? '-' }}</td>
                            <td><span class="badge badge-danger">{{ $p->poin }} Poin</span></td>
                            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($p->status_verifikasi == 'Menunggu')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif($p->status_verifikasi == 'Diverifikasi')
                                    <span class="badge badge-success">Diverifikasi</span>
                                @elseif($p->status_verifikasi == 'Ditolak')
                                    <span class="badge badge-danger">Ditolak</span>
                                @elseif($p->status_verifikasi == 'Revisi')
                                    <span class="badge badge-info">Perlu Revisi</span>
                                @endif
                                @if($p->catatan_verifikasi)
                                    <br><small class="text-muted">{{ $p->catatan_verifikasi }}</small>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pelanggaran yang dicatat</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Prestasi Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Prestasi yang Saya Catat</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Jenis Prestasi</th>
                            <th>Poin</th>
                            <th>Tanggal</th>
                            <th>Status Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasis as $key => $p)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $p->siswa->nama_siswa ?? '-' }}</td>
                            <td>{{ $p->jenisPrestasi->nama_prestasi ?? '-' }}</td>
                            <td><span class="badge badge-success">{{ $p->poin }} Poin</span></td>
                            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($p->status_verifikasi == 'Menunggu')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif($p->status_verifikasi == 'Diverifikasi')
                                    <span class="badge badge-success">Diverifikasi</span>
                                @elseif($p->status_verifikasi == 'Ditolak')
                                    <span class="badge badge-danger">Ditolak</span>
                                @elseif($p->status_verifikasi == 'Revisi')
                                    <span class="badge badge-info">Perlu Revisi</span>
                                @endif
                                @if($p->catatan_verifikasi)
                                    <br><small class="text-muted">{{ $p->catatan_verifikasi }}</small>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada prestasi yang dicatat</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection