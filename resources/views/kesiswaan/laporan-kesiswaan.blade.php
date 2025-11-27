@extends('kesiswaan.layout.kesiswaanmain')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Generate Laporan Kesiswaan</h1>
    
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
                    <form method="POST" action="/kesiswaan/laporan-excel/generate" id="laporanForm">
                        @csrf
                        
                        <div class="form-group">
                            <label class="font-weight-bold">Pilih Jenis Laporan</label>
                            <select name="type" class="form-control form-control-lg" id="jenisLaporan" required>
                                <option value="">-- Pilih Jenis Laporan --</option>
                                <optgroup label="Laporan Pelanggaran">
                                    <option value="pelanggaran_lengkap">Pelanggaran Siswa (Lengkap)</option>
                                    <option value="verifikasi_pelanggaran">Verifikasi Pelanggaran</option>
                                    <option value="rekap_poin">Rekap Total Poin Siswa</option>
                                </optgroup>
                                <optgroup label="Laporan Sanksi">
                                    <option value="sanksi_otomatis">Sanksi Otomatis</option>
                                    <option value="pelaksanaan_sanksi">Pelaksanaan Sanksi BK</option>
                                    <option value="sanksi_selesai">Sanksi Selesai</option>
                                    <option value="sanksi_proses">Sanksi Masih Berjalan</option>
                                </optgroup>
                                <optgroup label="Laporan Prestasi">
                                    <option value="prestasi">Prestasi Siswa</option>
                                </optgroup>
                                <optgroup label="Laporan Per Kategori">
                                    <option value="per_kelas">Laporan Per Kelas</option>
                                    <option value="per_siswa">Laporan Per Siswa</option>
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

                        <!-- Filter Kelas -->
                        <div id="filterKelas" style="display:none;">
                            <div class="form-group">
                                <label>Kelas <span class="text-danger" id="kelasRequired"></span></label>
                                <select name="kelas_id" class="form-control" id="selectKelas">
                                    <option value="">Semua Kelas</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->kelas_id }}">{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Filter Siswa -->
                        <div id="filterSiswa" style="display:none;">
                            <div class="form-group">
                                <label>Siswa <span class="text-danger">*</span></label>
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

                        <!-- Filter Tahun Ajaran -->
                        <div id="filterTahunAjaran" style="display:none;">
                            <div class="form-group">
                                <label>Tahun Ajaran</label>
                                <select name="tahun_ajaran_id" class="form-control">
                                    <option value="">Semua Tahun Ajaran</option>
                                    @foreach($tahunAjarans as $ta)
                                        <option value="{{ $ta->tahun_ajaran_id }}">{{ $ta->tahun_ajaran }} - {{ $ta->semester }}</option>
                                    @endforeach
                                </select>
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
    document.getElementById('filterKelas').style.display = 'none';
    document.getElementById('filterSiswa').style.display = 'none';
    document.getElementById('filterTahunAjaran').style.display = 'none';
    document.getElementById('filterStatusVerifikasi').style.display = 'none';
    
    // Reset required
    document.getElementById('selectKelas').removeAttribute('required');
    document.getElementById('selectSiswa').removeAttribute('required');
    document.getElementById('kelasRequired').textContent = '';
    
    // Show relevant filters
    if (value === 'pelanggaran_lengkap') {
        document.getElementById('filterTanggal').style.display = 'block';
        document.getElementById('filterKelas').style.display = 'block';
        document.getElementById('filterTahunAjaran').style.display = 'block';
    } else if (value === 'verifikasi_pelanggaran') {
        document.getElementById('filterStatusVerifikasi').style.display = 'block';
    } else if (value === 'rekap_poin') {
        document.getElementById('filterKelas').style.display = 'block';
    } else if (value === 'prestasi') {
        document.getElementById('filterTahunAjaran').style.display = 'block';
        document.getElementById('filterKelas').style.display = 'block';
    } else if (value === 'per_kelas') {
        document.getElementById('filterKelas').style.display = 'block';
        document.getElementById('selectKelas').setAttribute('required', 'required');
        document.getElementById('kelasRequired').textContent = '*';
    } else if (value === 'per_siswa') {
        document.getElementById('filterSiswa').style.display = 'block';
        document.getElementById('selectSiswa').setAttribute('required', 'required');
    }
});
</script>
@endsection
