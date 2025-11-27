@extends('kesiswaan.layout.kesiswaanmain')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Monitoring Siswa</h6>
                </div>
                <div class="col-md-6">
                    <form method="GET" action="{{ route('kesiswaan.monitoring') }}" id="filterForm">
                        <select name="tahun_ajaran_id" class="form-control" onchange="document.getElementById('filterForm').submit()">
                            <option value="">Semua Tahun Ajaran</option>
                            @foreach($tahunAjarans as $tahun)
                                <option value="{{ $tahun->tahun_ajaran_id }}" {{ $selectedTahunAjaran == $tahun->tahun_ajaran_id ? 'selected' : '' }}>
                                    {{ $tahun->tahun_ajaran }} - {{ $tahun->semester }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($selectedTahunAjaran)
                @php
                    $selectedTahun = $tahunAjarans->where('tahun_ajaran_id', $selectedTahunAjaran)->first();
                @endphp
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Menampilkan data monitoring untuk tahun ajaran: <strong>{{ $selectedTahun->tahun_ajaran }} - {{ $selectedTahun->semester }}</strong>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Menampilkan data monitoring untuk semua tahun ajaran
                </div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Total Pelanggaran</th>
                            <th>Total Poin Pelanggaran</th>
                            <th>Total Prestasi</th>
                            <th>Total Poin Prestasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $index => $siswa)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $siswa->nis }}</td>
                            <td>{{ $siswa->nama_siswa }}</td>
                            <td>{{ $siswa->kelas->nama_kelas }}</td>
                            <td>
                                <span class="badge badge-{{ $siswa->pelanggaran_count > 0 ? 'danger' : 'success' }}">
                                    {{ $siswa->pelanggaran_count }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $siswa->total_poin_pelanggaran > 0 ? 'danger' : 'success' }}">
                                    {{ $siswa->total_poin_pelanggaran ?? 0 }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $siswa->prestasi_count > 0 ? 'success' : 'secondary' }}">
                                    {{ $siswa->prestasi_count }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $siswa->total_poin_prestasi > 0 ? 'success' : 'secondary' }}">
                                    {{ $siswa->total_poin_prestasi ?? 0 }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $totalPoin = ($siswa->total_poin_pelanggaran ?? 0) - ($siswa->total_poin_prestasi ?? 0);
                                @endphp
                                @if($totalPoin >= 100)
                                    <span class="badge badge-danger">Kritis</span>
                                @elseif($totalPoin >= 50)
                                    <span class="badge badge-warning">Perlu Perhatian</span>
                                @else
                                    <span class="badge badge-success">Baik</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('kesiswaan.monitoring.show', $siswa->siswa_id) }}{{ $selectedTahunAjaran ? '?tahun_ajaran_id=' . $selectedTahunAjaran : '' }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data siswa</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection