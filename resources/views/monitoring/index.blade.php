@extends(auth()->user()->level === 'kepsek' ? 'kepsek.layout.kepsekmain' : 'admin.layout.adminmain')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs" id="monitoringTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="pelanggaran-tab" data-toggle="tab" href="#pelanggaran" role="tab">
                <i class="fas fa-exclamation-triangle"></i> Monitoring Pelanggaran
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="prestasi-tab" data-toggle="tab" href="#prestasi" role="tab">
                <i class="fas fa-trophy"></i> Monitoring Prestasi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="sanksi-tab" data-toggle="tab" href="#sanksi" role="tab">
                <i class="fas fa-gavel"></i> Monitoring Sanksi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="pelaksanaan-tab" data-toggle="tab" href="#pelaksanaan" role="tab">
                <i class="fas fa-tasks"></i> Monitoring Pelaksanaan Sanksi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="bk-tab" data-toggle="tab" href="#bk" role="tab">
                <i class="fas fa-user-md"></i> Monitoring BK
            </a>
        </li>
    </ul>
    
    <!-- Tab Content -->
    <div class="tab-content" id="monitoringTabContent">
        <!-- Monitoring Pelanggaran -->
        <div class="tab-pane fade show active" id="pelanggaran" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Total Poin</th>
                                    <th>Status</th>
                                    <th>Jumlah Pelanggaran</th>
                                    <th>Catatan Terakhir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswaData as $index => $data)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $data['siswa']->nama_siswa }}</td>
                                    <td>{{ $data['siswa']->kelas->nama_kelas ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $data['total_poin'] > 50 ? 'danger' : ($data['total_poin'] > 30 ? 'warning' : ($data['total_poin'] > 15 ? 'info' : 'success')) }}">
                                            {{ $data['total_poin'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $data['status'] == 'Sangat Berat' ? 'danger' : ($data['status'] == 'Berat' ? 'warning' : ($data['status'] == 'Sedang' ? 'info' : 'success')) }}">
                                            {{ $data['status'] }}
                                        </span>
                                    </td>
                                    <td>{{ $data['pelanggaran_count'] }}</td>
                                    <td>
                                        @if($data['monitoring'])
                                            <small>{{ Str::limit($data['monitoring']->catatan, 50) }}</small><br>
                                            <small class="text-muted">oleh {{ $data['monitoring']->guru->nama ?? 'Admin' }}</small>
                                        @else
                                            <span class="text-muted">Belum ada catatan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('monitoring.show', $data['siswa']->siswa_id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="alert alert-info mb-0">
                                            <i class="fas fa-info-circle"></i> 
                                            Belum ada siswa dengan pelanggaran yang perlu dimonitor.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Monitoring Prestasi -->
        <div class="tab-pane fade" id="prestasi" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jenis Prestasi</th>
                                    <th>Poin</th>
                                    <th>Tingkat</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($prestasiData as $index => $prestasi)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $prestasi->siswa->nama_siswa ?? '-' }}</td>
                                    <td>{{ $prestasi->siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $prestasi->jenisPrestasi->nama_prestasi ?? '-' }}</td>
                                    <td><span class="badge badge-success">{{ $prestasi->poin }}</span></td>
                                    <td>{{ $prestasi->tingkat ?? '-' }}</td>
                                    <td>{{ $prestasi->tanggal ? $prestasi->tanggal->format('d/m/Y') : '-' }}</td>
                                    <td>
                                        <span class="badge badge-success">{{ $prestasi->status_verifikasi }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="alert alert-info mb-0">
                                            <i class="fas fa-info-circle"></i> Belum ada data prestasi.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Monitoring Sanksi -->
        <div class="tab-pane fade" id="sanksi" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Pelanggaran</th>
                                    <th>Jenis Sanksi</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sanksiData as $index => $sanksi)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $sanksi->pelanggaran->siswa->nama_siswa ?? '-' }}</td>
                                    <td>{{ $sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $sanksi->pelanggaran->jenisPelanggaran->nama_pelanggaran ?? '-' }}</td>
                                    <td>{{ $sanksi->jenisSanksi->nama_sanksi ?? '-' }}</td>
                                    <td>{{ Str::limit($sanksi->deskripsi ?? '-', 50) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $sanksi->status == 'selesai' ? 'success' : 'warning' }}">
                                            {{ $sanksi->status ?? 'pending' }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="alert alert-info mb-0">
                                            <i class="fas fa-info-circle"></i> Belum ada data sanksi.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Monitoring Pelaksanaan Sanksi -->
        <div class="tab-pane fade" id="pelaksanaan" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Sanksi</th>
                                    <th>Tanggal Pelaksanaan</th>
                                    <th>Guru Pengawas</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pelaksanaanSanksiData as $index => $pelaksanaan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pelaksanaan->sanksi->pelanggaran->siswa->nama_siswa ?? '-' }}</td>
                                    <td>{{ $pelaksanaan->sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $pelaksanaan->sanksi->jenisSanksi->nama_sanksi ?? '-' }}</td>
                                    <td>{{ $pelaksanaan->tanggal_pelaksanaan ? $pelaksanaan->tanggal_pelaksanaan->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $pelaksanaan->guruPengawas->nama_guru ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $pelaksanaan->status == 'selesai' ? 'success' : 'warning' }}">
                                            {{ $pelaksanaan->status ?? 'pending' }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="alert alert-info mb-0">
                                            <i class="fas fa-info-circle"></i> Belum ada data pelaksanaan sanksi.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Monitoring BK -->
        <div class="tab-pane fade" id="bk" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Guru Konselor</th>
                                    <th>Jenis Bimbingan</th>
                                    <th>Tanggal</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bkData as $index => $bk)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $bk->siswa->nama_siswa ?? '-' }}</td>
                                    <td>{{ $bk->siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $bk->guruKonselor->nama_guru ?? '-' }}</td>
                                    <td>{{ $bk->jenis_bimbingan ?? '-' }}</td>
                                    <td>{{ $bk->tanggal_bimbingan ? $bk->tanggal_bimbingan->format('d/m/Y') : '-' }}</td>
                                    <td>{{ Str::limit($bk->catatan ?? '-', 50) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="alert alert-info mb-0">
                                            <i class="fas fa-info-circle"></i> Belum ada data bimbingan konseling.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection