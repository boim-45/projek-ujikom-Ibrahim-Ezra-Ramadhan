@extends('guru.layout.gurumain')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Generate Laporan Guru</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="m-0"><i class="fas fa-file-download"></i> Generate Laporan Excel</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="/guru/laporan-excel/generate" id="laporanForm">
                        @csrf
                        
                        <div class="form-group">
                            <label class="font-weight-bold">Pilih Jenis Laporan</label>
                            <select name="type" class="form-control form-control-lg" id="jenisLaporan" required>
                                <option value="">-- Pilih Jenis Laporan --</option>
                                <optgroup label="Laporan Pelanggaran">
                                    <option value="pelanggaran_saya">Pelanggaran yang Saya Input</option>
                                    <option value="verifikasi_pelanggaran">Status Verifikasi Pelanggaran</option>
                                </optgroup>
                                <optgroup label="Laporan Tindak Lanjut">
                                    <option value="tindak_lanjut_sanksi">Tindak Lanjut Sanksi dari BK</option>
                                    <option value="poin_siswa">Poin Pelanggaran Siswa Tertentu</option>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Filter Tanggal -->
                        <div id="filterTanggal" style="display:none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal Dari</label>
                                        <input type="date" name="tanggal_dari" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal Sampai</label>
                                        <input type="date" name="tanggal_sampai" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Status Verifikasi -->
                        <div id="filterStatusVerifikasi" style="display:none;">
                            <div class="form-group">
                                <label>Status Verifikasi</label>
                                <select name="status_verifikasi" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="verified">Verified</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                        </div>

                        <!-- Filter Siswa -->
                        <div id="filterSiswa" style="display:none;">
                            <div class="form-group">
                                <label>Pilih Siswa <span class="text-danger">*</span></label>
                                <select name="siswa_id" class="form-control" id="selectSiswa">
                                    <option value="">-- Pilih Siswa --</option>
                                    @php
                                        $allSiswa = \App\Models\Siswa::with('kelas')->orderBy('nama_siswa')->get();
                                    @endphp
                                    @foreach($allSiswa as $siswa)
                                        <option value="{{ $siswa->siswa_id }}">
                                            {{ $siswa->nis }} - {{ $siswa->nama_siswa }} ({{ $siswa->kelas->nama_kelas ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block mt-4">
                            <i class="fas fa-download"></i> Download Laporan Excel
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info Box -->
            <div class="card mt-3 border-left-info">
                <div class="card-body">
                    <h6 class="text-info"><i class="fas fa-info-circle"></i> Informasi</h6>
                    <ul class="mb-0 small">
                        <li>Pilih jenis laporan yang ingin di-generate</li>
                        <li>Laporan hanya menampilkan data yang Anda input/tangani</li>
                        <li>Filter tambahan akan muncul sesuai jenis laporan</li>
                        <li>File akan otomatis terdownload dalam format CSV</li>
                        <li>Buka file dengan Excel untuk hasil terbaik</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('jenisLaporan').addEventListener('change', function() {
    const value = this.value;
    
    // Hide all filters
    document.getElementById('filterTanggal').style.display = 'none';
    document.getElementById('filterStatusVerifikasi').style.display = 'none';
    document.getElementById('filterSiswa').style.display = 'none';
    
    // Reset required
    document.getElementById('selectSiswa').removeAttribute('required');
    
    // Show relevant filters
    if (value === 'pelanggaran_saya') {
        document.getElementById('filterTanggal').style.display = 'block';
    } else if (value === 'verifikasi_pelanggaran') {
        document.getElementById('filterStatusVerifikasi').style.display = 'block';
    } else if (value === 'poin_siswa') {
        document.getElementById('filterSiswa').style.display = 'block';
        document.getElementById('selectSiswa').setAttribute('required', 'required');
    }
});
</script>
@endsection
