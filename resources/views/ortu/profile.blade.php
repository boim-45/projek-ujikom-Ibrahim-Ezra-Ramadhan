@extends('ortu.layout.ortumain')
@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user"></i> Profil Orang Tua</h1>
    </div>

    <!-- Info Orang Tua -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pribadi</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    <div class="bg-light d-flex align-items-center justify-content-center mb-3" style="width: 200px; height: 200px; margin: 0 auto;">
                        <i class="fas fa-user fa-4x text-gray-400"></i>
                    </div>
                    <h5 class="font-weight-bold text-primary">{{ $orangtua->nama_orangtua }}</h5>
                    <p class="text-muted">{{ ucfirst($orangtua->hubungan) }}</p>
                </div>
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nama Lengkap</strong></td>
                                    <td>:</td>
                                    <td>{{ $orangtua->nama_orangtua }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Hubungan</strong></td>
                                    <td>:</td>
                                    <td>{{ ucfirst($orangtua->hubungan) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan</strong></td>
                                    <td>:</td>
                                    <td>{{ $orangtua->pekerjaan ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Pendidikan</strong></td>
                                    <td>:</td>
                                    <td>{{ $orangtua->pendidikan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon</strong></td>
                                    <td>:</td>
                                    <td>{{ $orangtua->no_telp }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat</strong></td>
                                    <td>:</td>
                                    <td>{{ $orangtua->alamat ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Anak -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Anak</h6>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <td width="200"><strong>Nama Siswa</strong></td>
                    <td>:</td>
                    <td>{{ $orangtua->siswa->nama_siswa ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>NIS</strong></td>
                    <td>:</td>
                    <td>{{ $orangtua->siswa->nis ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Kelas</strong></td>
                    <td>:</td>
                    <td>{{ $orangtua->siswa->kelas->nama_kelas ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Informasi Akun -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Akun</h6>
        </div>
        <div class="card-body">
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
                            <td><span class="badge badge-primary">{{ ucfirst(auth()->user()->level) }}</span></td>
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
@endsection