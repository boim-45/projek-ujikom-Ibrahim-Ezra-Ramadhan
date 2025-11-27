@extends('bk.layout.bkmain')
@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">History Bimbingan Konseling</h6>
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
                            <th>Jenis Bimbingan</th>
                            <th>Tindak Lanjut</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bimbingans as $key => $bimbingan)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $bimbingan->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $bimbingan->siswa->nama_siswa }}</td>
                            <td>{{ $bimbingan->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $bimbingan->topik }}</td>
                            <td>{{ Str::limit($bimbingan->tindakan, 50) }}</td>
                            <td>
                                <span class="badge badge-{{ $bimbingan->status ? 'success' : 'warning' }}">
                                    {{ $bimbingan->status ? 'Selesai' : 'Proses' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> 
                                    Belum ada history bimbingan konseling.
                                    <br><small>Data akan muncul setelah Anda menginput bimbingan.</small>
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