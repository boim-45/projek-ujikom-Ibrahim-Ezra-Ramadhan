@extends('kepsek.layout.kepsekmain')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Generate Laporan Kepala Sekolah</h1>
    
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
                    <form method="POST" action="/kepsek/laporan-excel/generate" id="laporanForm">
                        @csrf
                        
                        <div class="form-group">
                            <label class="font-weight-bold">Pilih Jenis Laporan</label>
                            <select name="type" class="form-control form-control-lg" id="jenisLaporan" required>
                                <option value="">-- Pilih Jenis Laporan --</option>
                                <optgroup label="Laporan Pelanggaran & Sanksi">
                                    <option value="pelanggaran_sekolah">Pelanggaran Seluruh Sekolah</option>
                                    <option value="sanksi">Laporan Sanksi</option>
                                    <option value="pelaksanaan_sanksi">Pelaksanaan Sanksi BK</option>
                                </optgroup>
                                <optgroup label="Laporan Prestasi & Verifikasi">
                                    <option value="prestasi">Prestasi Siswa</option>
                                    <option value="verifikasi">Verifikasi Pelanggaran & Prestasi</option>
                                </optgroup>
                                <optgroup label="Laporan Analisis">
                                    <option value="kelas_bermasalah">Kelas Bermasalah (Poin Tertinggi)</option>
                                    <option value="siswa_bermasalah">Siswa Bermasalah (Poin Tertinggi)</option>
                                    <option value="siswa_berprestasi">Siswa Berprestasi</option>
                                </optgroup>
                                <optgroup label="Laporan Rekap">
                                    <option value="rekap_semester">Rekap Semester/Tahun Ajaran</option>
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

                        <!-- Filter Tahun Ajaran -->
                        <div id="filterTahunAjaran" style="display:none;">
                            <div class="form-group">
                                <label>Tahun Ajaran <span class="text-danger" id="taRequired"></span></label>
                                <select name="tahun_ajaran_id" class="form-control" id="selectTahunAjaran">
                                    <option value="">Semua Tahun Ajaran</option>
                                    @foreach($tahunAjarans as $ta)
                                        <option value="{{ $ta->tahun_ajaran_id }}">{{ $ta->tahun_ajaran }} - {{ $ta->semester }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Filter Status Sanksi -->
                        <div id="filterStatusSanksi" style="display:none;">
                            <div class="form-group">
                                <label>Status Sanksi</label>
                                <select name="status_sanksi" class="form-control">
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
                        <li>Laporan ini khusus untuk kepala sekolah dengan data strategis</li>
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
    document.getElementById('filterTahunAjaran').style.display = 'none';
    document.getElementById('filterStatusSanksi').style.display = 'none';
    
    // Reset required
    document.getElementById('selectTahunAjaran').removeAttribute('required');
    document.getElementById('taRequired').textContent = '';
    
    // Show relevant filters
    if (value === 'pelanggaran_sekolah') {
        document.getElementById('filterTahunAjaran').style.display = 'block';
        document.getElementById('filterTanggal').style.display = 'block';
    } else if (value === 'sanksi') {
        document.getElementById('filterStatusSanksi').style.display = 'block';
    } else if (value === 'prestasi') {
        document.getElementById('filterTahunAjaran').style.display = 'block';
    } else if (value === 'rekap_semester') {
        document.getElementById('filterTahunAjaran').style.display = 'block';
        document.getElementById('selectTahunAjaran').setAttribute('required', 'required');
        document.getElementById('taRequired').textContent = '*';
    }
});
</script>
@endsection
