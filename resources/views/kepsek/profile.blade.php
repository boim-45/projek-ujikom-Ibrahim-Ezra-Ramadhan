@extends('kepsek.layout.kepsekmain')
@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user"></i> Profil Kepala Sekolah</h1>
    </div>

    <!-- Info Kepsek -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pribadi</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    <div class="bg-light d-flex align-items-center justify-content-center mb-3" style="width: 200px; height: 200px; margin: 0 auto;">
                        <i class="fas fa-user-tie fa-4x text-gray-400"></i>
                    </div>
                    <h5 class="font-weight-bold text-primary">{{ auth()->user()->nama_lengkap }}</h5>
                    <p class="text-muted">Kepala Sekolah</p>
                </div>
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Username</strong></td>
                                    <td>:</td>
                                    <td>{{ auth()->user()->username }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Lengkap</strong></td>
                                    <td>:</td>
                                    <td>{{ auth()->user()->nama_lengkap }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Level</strong></td>
                                    <td>:</td>
                                    <td><span class="badge badge-info">{{ ucfirst(auth()->user()->level) }}</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Status Akun</strong></td>
                                    <td>:</td>
                                    <td>
                                        <span class="badge badge-{{ auth()->user()->is_active ? 'success' : 'danger' }}">
                                            {{ auth()->user()->is_active ? 'Aktif' : 'Non-Aktif' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Login Terakhir</strong></td>
                                    <td>:</td>
                                    <td>{{ auth()->user()->last_login ? auth()->user()->last_login->format('d/m/Y H:i') : 'Belum pernah login' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Bergabung Sejak</strong></td>
                                    <td>:</td>
                                    <td>{{ auth()->user()->created_at->format('d/m/Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Role -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Role</h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Kepala Sekolah</strong> - Anda memiliki akses untuk memonitor dan menganalisis seluruh aktivitas kesiswaan serta membuat keputusan strategis.
            </div>
            <h6 class="font-weight-bold mb-3">Hak Akses:</h6>
            <div class="row">
                <div class="col-md-6">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success mr-2"></i> Dashboard Analytics</li>
                        <li><i class="fas fa-check text-success mr-2"></i> Laporan Eksekutif</li>
                        <li><i class="fas fa-check text-success mr-2"></i> Monitoring Kinerja</li>
                        <li><i class="fas fa-check text-success mr-2"></i> Data Statistik</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success mr-2"></i> Trend Analysis</li>
                        <li><i class="fas fa-check text-success mr-2"></i> Monitoring Sanksi</li>
                        <li><i class="fas fa-check text-success mr-2"></i> Evaluasi Program</li>
                        <li><i class="fas fa-check text-success mr-2"></i> Strategic Planning</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection