@extends('guru.layout.gurumain')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Guru</h1>
    </div>

    <div class="row">
        <!-- Total Pelanggaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pelanggaran Dicatat</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPelanggaran }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Pelanggaran Menunggu -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pelanggaran Menunggu</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pelanggaranMenunggu }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>


    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
                </div>
                <div class="card-body">
                    <p><strong>Selamat datang!</strong></p>
                    <p>Anda dapat mencatat pelanggaran siswa melalui menu yang tersedia.</p>
                    <p>Data yang Anda catat akan menunggu verifikasi dari Admin atau Kesiswaan sebelum resmi tercatat dalam sistem.</p>
                    <hr>
                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1"></i>
                        Status verifikasi dapat dilihat di menu Laporan
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection