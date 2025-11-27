@extends('kepsek.layout.kepsekmain')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chart-bar"></i> Analytics Dashboard</h1>
    </div>



    <!-- Class Statistics -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Statistik Per Kelas</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Total Siswa</th>
                            <th>Total Pelanggaran</th>
                            <th>Total Prestasi</th>
                            <th>Rasio P/P</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kelasStats as $stat)
                        <tr>
                            <td>{{ $stat['nama_kelas'] }}</td>
                            <td>{{ $stat['total_siswa'] }}</td>
                            <td>
                                <span class="badge badge-danger">{{ $stat['total_pelanggaran'] }}</span>
                            </td>
                            <td>
                                <span class="badge badge-success">{{ $stat['total_prestasi'] }}</span>
                            </td>
                            <td>
                                @php
                                    $ratio = $stat['total_prestasi'] > 0 ? round($stat['total_pelanggaran'] / $stat['total_prestasi'], 2) : $stat['total_pelanggaran'];
                                @endphp
                                <span class="badge badge-{{ $ratio > 2 ? 'danger' : ($ratio > 1 ? 'warning' : 'success') }}">
                                    {{ $ratio }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Lists -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Top 10 Pelanggar</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topViolators as $key => $siswa)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $siswa->nama_siswa }}</td>
                                    <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-danger">{{ $siswa->pelanggaran_count }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Top 10 Berprestasi</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topAchievers as $key => $siswa)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $siswa->nama_siswa }}</td>
                                    <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-success">{{ $siswa->prestasi_count }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection