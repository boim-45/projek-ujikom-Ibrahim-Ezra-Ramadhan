@extends('wali.layout.walimain')

@section('title', 'Data Siswa Kelas')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Siswa {{ $kelas ? $kelas->nama_kelas : 'Tidak Ada Kelas' }}</h1>
    </div>

    @if(!$kelas)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            Anda belum ditugaskan sebagai wali kelas. Silakan hubungi administrator.
        </div>
    @else
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Daftar Siswa Kelas {{ $kelas->nama_kelas }} ({{ $siswaList->count() }} siswa)
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Total Pelanggaran</th>
                                <th>Poin Pelanggaran</th>
                                <th>Total Prestasi</th>
                                <th>Poin Prestasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswaList as $index => $siswa)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $siswa->nis }}</td>
                                <td>{{ $siswa->nama_siswa }}</td>
                                <td>
                                    <span class="badge badge-danger">{{ $siswa->total_pelanggaran }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-warning">{{ $siswa->total_poin_pelanggaran }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-success">{{ $siswa->total_prestasi }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $siswa->total_poin_prestasi }}</span>
                                </td>
                                <td>
                                    <a href="{{ url('/wali/siswa/' . $siswa->siswa_id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data siswa</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "order": [[ 1, "asc" ]],
            "pageLength": 25
        });
    });
</script>
@endsection