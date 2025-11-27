<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Profil Siswa</title>
    <link href="{{asset('asset_admin/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link href="{{asset('asset_admin/css/sb-admin-2.min.css')}}" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <a href="/siswa/dashboard" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </nav>
                
                <div class="container-fluid">
                    @if(isset($error))
                        <div class="alert alert-warning">{{ $error }}</div>
                    @else
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user"></i> Profil Siswa</h1>
                    </div>

    <!-- Info Siswa -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pribadi</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    @if($siswa->foto)
                        <img src="{{ asset('uploads/foto_siswa/' . $siswa->foto) }}" alt="Foto Siswa" class="img-thumbnail mb-3" style="width: 200px; height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center mb-3" style="width: 200px; height: 200px; margin: 0 auto;">
                            <i class="fas fa-user fa-4x text-gray-400"></i>
                        </div>
                    @endif
                    <h5 class="font-weight-bold text-primary">{{ $siswa->nama_siswa }}</h5>
                    <p class="text-muted">{{ $siswa->nis }}</p>
                </div>
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>NIS</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->nis }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NISN</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->nisn }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Lengkap</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->nama_siswa }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kelas</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Tempat Lahir</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->tempat_lahir }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Lahir</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->tanggal_lahir->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->no_telp }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat</strong></td>
                                    <td>:</td>
                                    <td>{{ $siswa->alamat }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Orang Tua -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Orang Tua/Wali</h6>
        </div>
        <div class="card-body">
            @forelse($siswa->orangtua as $ortu)
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title text-primary">{{ ucfirst($ortu->hubungan) }}</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td><strong>Nama</strong></td>
                                    <td>:</td>
                                    <td>{{ $ortu->nama_orangtua }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan</strong></td>
                                    <td>:</td>
                                    <td>{{ $ortu->pekerjaan }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td><strong>Pendidikan</strong></td>
                                    <td>:</td>
                                    <td>{{ $ortu->pendidikan }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon</strong></td>
                                    <td>:</td>
                                    <td>{{ $ortu->no_telp }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <strong>Alamat:</strong> {{ $ortu->alamat }}
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Data orang tua belum tersedia.
            </div>
            @endforelse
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
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{asset('asset_admin/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('asset_admin/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('asset_admin/js/sb-admin-2.min.js')}}"></script>
</body>
</html>