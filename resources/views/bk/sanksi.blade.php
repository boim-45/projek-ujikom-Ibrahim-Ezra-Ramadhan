@extends('bk.layout.bkmain')
@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Sanksi Siswa</h6>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Sanksi</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                            <th>Pelaksanaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sanksis as $key => $sanksi)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $sanksi->pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $sanksi->jenis_sanksi }}</td>
                            <td>{{ $sanksi->tanggal_mulai->format('d/m/Y') }}</td>
                            <td>
                                @if($sanksi->status == 'direncanakan')
                                    <span class="badge badge-warning">Direncanakan</span>
                                @elseif($sanksi->status == 'proses')
                                    <span class="badge badge-info">Proses</span>
                                @elseif($sanksi->status == 'selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $sanksi->pelaksanaanSanksi->count() }} kali pelaksanaan</small>
                            </td>
                            <td>
                                <a href="/bk/sanksi/{{ $sanksi->sanksi_id }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> Belum ada sanksi yang perlu ditindaklanjuti.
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
@endsection
