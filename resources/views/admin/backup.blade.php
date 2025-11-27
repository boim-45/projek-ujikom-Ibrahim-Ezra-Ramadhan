@extends('admin.layout.adminmain')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <!-- Backup Database Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Backup Database</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <p>Buat backup database sistem pelanggaran untuk keamanan data.</p>
                    <ul>
                        <li>Backup otomatis: Daily incremental backup (00:00)</li>
                        <li>Weekly full backup (Minggu 02:00)</li>
                        <li>Monthly archive backup (Akhir bulan)</li>
                    </ul>
                </div>
                <div class="col-md-4 text-right">
                    <form method="POST" action="/backup/create" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-download"></i> Buat Backup
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Restore Database Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">Restore Database</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <p>Restore database dari file backup (.sql)</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Peringatan:</strong> Proses restore akan mengganti semua data yang ada!
                    </div>
                </div>
                <div class="col-md-4">
                    <form method="POST" action="/backup/restore">
                        @csrf
                        <div class="form-group">
                            <label>Pilih File Backup:</label>
                            <select name="backup_file" class="form-control" required>
                                <option value="">-- Pilih File Backup --</option>
                                @foreach($backups as $backup)
                                    <option value="{{ $backup['name'] }}">{{ $backup['name'] }} ({{ $backup['date'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning btn-block" onclick="return confirm('Yakin ingin restore database? Data saat ini akan diganti!')">
                            <i class="fas fa-upload"></i> Restore Database
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Backup Files List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">File Backup Tersedia</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $key => $backup)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $backup['name'] }}</td>
                            <td>{{ number_format($backup['size'] / 1024, 2) }} KB</td>
                            <td>{{ $backup['date'] }}</td>
                            <td>
                                <a href="/backup/download/{{ $backup['name'] }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </a>
                                <form method="POST" action="/backup/delete/{{ $backup['name'] }}" style="display: inline;" onsubmit="return confirm('Yakin hapus file backup ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Belum ada file backup
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Database Structure Info -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-secondary">Struktur Database</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Tabel Utama:</h6>
                    <ul>
                        <li><strong>GURU</strong> - Data guru dan staff</li>
                        <li><strong>SISWA</strong> - Data siswa</li>
                        <li><strong>KELAS</strong> - Data kelas</li>
                        <li><strong>USER</strong> - Data pengguna sistem</li>
                        <li><strong>PELANGGARAN</strong> - Data pelanggaran siswa</li>
                        <li><strong>PRESTASI</strong> - Data prestasi siswa</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Tabel Referensi:</h6>
                    <ul>
                        <li><strong>JENIS_PELANGGARAN</strong> - Master jenis pelanggaran</li>
                        <li><strong>JENIS_PRESTASI</strong> - Master jenis prestasi</li>
                        <li><strong>JENIS_SANKSI</strong> - Master jenis sanksi</li>
                        <li><strong>SANKSI</strong> - Data sanksi</li>
                        <li><strong>BIMBINGAN_KONSELING</strong> - Data BK</li>
                        <li><strong>MONITORING_PELANGGARAN</strong> - Data monitoring</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection