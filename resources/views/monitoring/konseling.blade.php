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
    <h1 class="h3 mb-4 text-gray-800">Data Konseling Siswa</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Konseling</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Tanggal</th>
                            <th width="15%">Siswa</th>
                            <th width="10%">Kelas</th>
                            <th width="12%">Jenis Layanan</th>
                            <th width="18%">Topik</th>
                            <th width="10%">Status</th>
                            <th width="12%">Konselor</th>
                            @if($user->level == 'admin')
                            <th width="8%">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($konselings as $index => $konseling)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $konseling->tanggal_konseling->format('d/m/Y') }}</td>
                            <td>{{ $konseling->siswa->nama_siswa ?? '-' }}</td>
                            <td>{{ $konseling->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $konseling->jenis_layanan }}</td>
                            <td>{{ Str::limit($konseling->topik, 50) }}</td>
                            <td class="text-center">
                                @if($konseling->status == 'Selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @elseif($konseling->status == 'Proses')
                                    <span class="badge badge-warning">Proses</span>
                                @else
                                    <span class="badge badge-info">{{ $konseling->status }}</span>
                                @endif
                            </td>
                            <td>{{ $konseling->guruKonselor->nama_guru ?? '-' }}</td>
                            @if($user->level == 'admin')
                            <td class="text-center">
                                <button class="btn btn-sm btn-info mb-1" data-toggle="modal" data-target="#detailModal{{ $konseling->bk_id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form action="/admin/konseling/{{ $konseling->bk_id }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data konseling ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger mb-1">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $user->level == 'admin' ? '9' : '8' }}" class="text-center">Tidak ada data konseling</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
@foreach($konselings as $konseling)
<div class="modal fade" id="detailModal{{ $konseling->bk_id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Konseling</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Tanggal</th>
                        <td>{{ $konseling->tanggal_konseling->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Siswa</th>
                        <td>{{ $konseling->siswa->nama_siswa ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $konseling->siswa->kelas->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Layanan</th>
                        <td>{{ $konseling->jenis_layanan }}</td>
                    </tr>
                    <tr>
                        <th>Topik</th>
                        <td>{{ $konseling->topik }}</td>
                    </tr>
                    <tr>
                        <th>Keluhan/Masalah</th>
                        <td>{{ $konseling->keluhan_masalah }}</td>
                    </tr>
                    <tr>
                        <th>Tindakan/Solusi</th>
                        <td>{{ $konseling->tindakan_solusi }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($konseling->status == 'Selesai')
                                <span class="badge badge-success">Selesai</span>
                            @elseif($konseling->status == 'Proses')
                                <span class="badge badge-warning">Proses</span>
                            @else
                                <span class="badge badge-info">{{ $konseling->status }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Konselor</th>
                        <td>{{ $konseling->guruKonselor->nama_guru ?? '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
