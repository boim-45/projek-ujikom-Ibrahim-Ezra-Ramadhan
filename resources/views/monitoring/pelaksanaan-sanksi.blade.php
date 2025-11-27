@php
    $user = auth()->user();
    if ($user->level == 'admin') {
        $layout = 'admin.layout.adminmain';
    } elseif ($user->level == 'kesiswaan') {
        $layout = 'kesiswaan.layout.kesiswaanmain';
    } elseif ($user->level == 'kepsek') {
        $layout = 'kepsek.layout.kepsekmain';
    } else {
        $layout = 'admin.layout.adminmain';
    }
@endphp
@extends($layout)
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Monitoring Pelaksanaan Sanksi</h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pelaksanaan Sanksi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Sanksi</th>
                            <th>Status</th>
                            <th>Guru Pengawas</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelaksanaans as $key => $pelaksanaan)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $pelaksanaan->tanggal_pelaksanaan ? $pelaksanaan->tanggal_pelaksanaan->format('d/m/Y') : '-' }}</td>
                            <td>{{ $pelaksanaan->sanksi->pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $pelaksanaan->sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $pelaksanaan->sanksi->jenis_sanksi }}</td>
                            <td>
                                <span class="badge badge-{{ $pelaksanaan->status == 'selesai' ? 'success' : ($pelaksanaan->status == 'sedang_dilaksanakan' ? 'warning' : 'secondary') }}">
                                    {{ str_replace('_', ' ', ucfirst($pelaksanaan->status)) }}
                                </span>
                            </td>
                            <td>{{ $pelaksanaan->guruPengawas->nama_guru }}</td>
                            <td>{{ $pelaksanaan->catatan }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection