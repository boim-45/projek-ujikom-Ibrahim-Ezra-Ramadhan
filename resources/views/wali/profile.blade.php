@extends('wali.layout.walimain')
@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user"></i> Profil Wali Kelas</h1>
    </div>

    <!-- Info Wali -->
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
                    <h5 class="font-weight-bold text-primary">{{ $guru->nama_guru }}</h5>
                    <p class="text-muted">{{ $guru->nip }}</p>
                </div>
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>NIP</strong></td>
                                    <td>:</td>
                                    <td>{{ $guru->nip }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Lengkap</strong></td>
                                    <td>:</td>
                                    <td>{{ $guru->nama_guru }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin</strong></td>
                                    <td>:</td>
                                    <td>{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Bidang Studi</strong></td>
                                    <td>:</td>
                                    <td>{{ $guru->bidang_studi }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>:</td>
                                    <td>{{ $guru->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon</strong></td>
                                    <td>:</td>
                                    <td>{{ $guru->no_telp }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(isset($kelas))
    <!-- Info Kelas yang Diwali -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Kelas yang Diwali</h6>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <td width="200"><strong>Nama Kelas</strong></td>
                    <td>:</td>
                    <td>{{ $kelas->nama_kelas }}</td>
                </tr>
                <tr>
                    <td><strong>Jumlah Siswa</strong></td>
                    <td>:</td>
                    <td>{{ $kelas->siswa->count() }} siswa</td>
                </tr>
            </table>
        </div>
    </div>
    @endif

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