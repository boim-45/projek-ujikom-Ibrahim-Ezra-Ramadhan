@extends('siswa.layout.siswamain')
@section('content')
<div class="container-fluid">
    @if(isset($error))
        <div class="alert alert-warning">{{ $error }}</div>
    @else
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Siswa</h1>
        <div class="text-right">
            <small class="text-muted">Selamat datang, {{ $siswa->nama_siswa }}</small>
        </div>
    </div>



    <!-- Content Row -->
    <div class="row">
        <!-- Total Pelanggaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Pelanggaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPelanggaran }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Prestasi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Prestasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPrestasi }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Poin Pelanggaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Poin Pelanggaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPoinPelanggaran }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-minus-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Poin Prestasi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Poin Prestasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPoinPrestasi }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-plus-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tahun Ajaran Aktif -->
    @if($tahunAktif)
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Tahun Ajaran {{ $tahunAktif->tahun_ajaran }} - {{ $tahunAktif->semester }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-left-danger">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pelanggaran Tahun Ini</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pelanggaranTahunIni }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-left-success">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Prestasi Tahun Ini</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $prestasiTahunIni }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Content Row -->
    <div class="row">
        <!-- Pelanggaran Terbaru -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-danger">Pelanggaran Terbaru</h6>
                    <a href="{{ route('siswa.violation') }}" class="btn btn-sm btn-outline-danger">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @forelse($recentPelanggaran as $pelanggaran)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-danger">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small text-gray-500">{{ $pelanggaran->tanggal->format('d/m/Y') }}</div>
                            <div class="font-weight-bold">{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</div>
                            <div class="small">
                                <span class="badge badge-danger">{{ $pelanggaran->poin }} poin</span>
                                <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : ($pelanggaran->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($pelanggaran->status_verifikasi) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <p>Tidak ada pelanggaran. Pertahankan!</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Prestasi Terbaru -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-success">Prestasi Terbaru</h6>
                    <a href="{{ route('siswa.achievement') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @forelse($recentPrestasi as $prestasi)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-success">
                                <i class="fas fa-trophy text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small text-gray-500">{{ $prestasi->tanggal->format('d/m/Y') }}</div>
                            <div class="font-weight-bold">{{ $prestasi->jenisPrestasi->nama_prestasi }}</div>
                            <div class="small">
                                <span class="badge badge-info">{{ ucfirst($prestasi->tingkat) }}</span>
                                <span class="badge badge-success">{{ $prestasi->poin }} poin</span>
                                <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : ($prestasi->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($prestasi->status_verifikasi) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted">
                        <i class="fas fa-star fa-2x mb-2"></i>
                        <p>Belum ada prestasi. Terus berprestasi!</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>


    @endif
</div>

<style>
.icon-circle {
    height: 2.5rem;
    width: 2.5rem;
    border-radius: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection