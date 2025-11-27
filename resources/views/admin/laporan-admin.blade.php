@extends('admin.layout.adminmain')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Generate Laporan</h1>
    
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
                    <form method="POST" action="/laporan/generate" id="laporanForm">
                        @csrf
                        
                        <div class="form-group">
                            <label class="font-weight-bold">Pilih Jenis Laporan</label>
                            <select name="type" class="form-control form-control-lg" id="jenisLaporan" required>
                                <option value="">-- Pilih Jenis Laporan --</option>
                                <optgroup label="Laporan Pelanggaran & Sanksi">
                                    <option value="pelanggaran">Laporan Pelanggaran Siswa</option>
                                    <option value="rekap_poin">Rekap Poin Pelanggaran</option>
                                    <option value="siswa_berisiko">Siswa Berisiko Tinggi</option>
                                    <option value="sanksi">Laporan Sanksi</option>
                                    <option value="pelaksanaan_sanksi">Pelaksanaan Sanksi BK</option>
                                </optgroup>
                                <optgroup label="Laporan Prestasi & Bimbingan">
                                    <option value="prestasi">Laporan Prestasi Siswa</option>
                                    <option value="bimbingan">Bimbingan Konseling</option>
                                </optgroup>
                                <optgroup label="Laporan Data Master">
                                    <option value="rekap_siswa_guru">Rekap Siswa & Guru</option>
                                    <option value="rekap_user">Rekap User Sistem</option>
                                    <option value="statistik">Statistik Keseluruhan</option>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Filter Tambahan (Hidden by default) -->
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

                        <div id="filterKelas" style="display:none;">
                            <div class="form-group">
                                <label>Kelas</label>
                                <select name="kelas_id" class="form-control">
                                    <option value="">Semua Kelas</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->kelas_id }}">{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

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

                        <div id="filterStatus" style="display:none;">
                            <div class="form-group">
                                <label>Status Sanksi</label>
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="direncanakan">Direncanakan</option>
                                    <option value="proses">Proses</option>
                                    <option value="selesai">Selesai</option>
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
    document.getElementById('filterTahunAjaran').style.display = 'none';
    document.getElementById('filterStatus').style.display = 'none';
    
    // Show relevant filters
    if (value === 'pelanggaran') {
        document.getElementById('filterTanggal').style.display = 'block';
        document.getElementById('filterKelas').style.display = 'block';
        document.getElementById('filterTahunAjaran').style.display = 'block';
    } else if (value === 'sanksi') {
        document.getElementById('filterStatus').style.display = 'block';
    } else if (value === 'prestasi') {
        document.getElementById('filterTahunAjaran').style.display = 'block';
    }
});
</script>
@endsection
