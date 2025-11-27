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
    <h1 class="h3 mb-4 text-gray-800">Monitoring Pelanggaran Siswa</h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pelanggaran</h6>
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
                            <th>Jenis Pelanggaran</th>
                            <th>Poin</th>
                            <th>Status</th>
                            <th>Guru Pencatat</th>
                            @if(auth()->user()->level == 'admin')
                            <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelanggarans as $key => $pelanggaran)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $pelanggaran->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td><span class="badge badge-danger">{{ $pelanggaran->poin }}</span></td>
                            <td>
                                <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : 'warning' }}">
                                    {{ ucfirst($pelanggaran->status_verifikasi) }}
                                </span>
                            </td>
                            <td>{{ $pelanggaran->guruPencatat->nama_guru }}</td>
                            @if(auth()->user()->level == 'admin')
                            <td>
                                <form method="POST" action="/admin/data/pelanggaran/{{ $pelanggaran->pelanggaran_id }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection