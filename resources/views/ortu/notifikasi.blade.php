@extends('ortu.layout.ortumain')
@section('content')
<div class="container-fluid">
    @if(isset($error))
        <div class="alert alert-warning">{{ $error }}</div>
    @else
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-bell"></i> Notifikasi - {{ $anak->nama_siswa }}</h1>
    </div>

    <!-- Content Row -->
    <!-- Pelanggaran Baru -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">Pelanggaran Terbaru (30 Hari Terakhir)</h6>
        </div>
        <div class="card-body">
            @forelse($pelanggaranBaru as $pelanggaran)
            <div class="alert alert-danger">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</strong>
                        <p class="mb-1">Poin: {{ $pelanggaran->poin }} | Guru: {{ $pelanggaran->guruPencatat->nama_guru ?? '-' }}</p>
                        <small class="text-muted">{{ $pelanggaran->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <span class="badge badge-danger">BARU</span>
                </div>
            </div>
            @empty
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Tidak ada pelanggaran baru dalam 30 hari terakhir.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Prestasi Baru -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Prestasi Terbaru (30 Hari Terakhir)</h6>
        </div>
        <div class="card-body">
            @forelse($prestasiBaru as $prestasi)
            <div class="alert alert-success">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $prestasi->jenisPrestasi->nama_prestasi }}</strong>
                        <p class="mb-1">Poin: {{ $prestasi->poin }} | Guru: {{ $prestasi->guruPencatat->nama_guru ?? '-' }}</p>
                        <small class="text-muted">{{ $prestasi->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <span class="badge badge-success">BARU</span>
                </div>
            </div>
            @empty
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Tidak ada prestasi baru dalam 30 hari terakhir.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Bimbingan Baru -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">Bimbingan Konseling Terbaru (30 Hari Terakhir)</h6>
        </div>
        <div class="card-body">
            @forelse($bimbinganBaru as $bimbingan)
            <div class="alert alert-info">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $bimbingan->jenis_layanan }} - {{ $bimbingan->topik }}</strong>
                        <p class="mb-1">{{ $bimbingan->keluhan_masalah }}</p>
                        <p class="mb-1">Konselor BK: {{ $bimbingan->guruKonselor->user->nama_lengkap ?? $bimbingan->guruKonselor->nama_guru ?? '-' }} ({{ $bimbingan->guruKonselor->user->level ?? 'BK' }}) | Status: {{ $bimbingan->status }}</p>
                        <small class="text-muted">{{ $bimbingan->tanggal_konseling->format('d/m/Y') }}</small>
                    </div>
                    <span class="badge badge-info">BARU</span>
                </div>
            </div>
            @empty
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Tidak ada bimbingan baru dalam 30 hari terakhir.
            </div>
            @endforelse
        </div>
    </div>
    @endif
</div>
@endsection