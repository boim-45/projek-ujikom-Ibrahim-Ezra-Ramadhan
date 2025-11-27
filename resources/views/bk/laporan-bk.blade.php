@extends('bk.layout.bkmain')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Generate Laporan BK</h1>
    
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
                    <form method="POST" action="/bk/laporan-excel/generate" id="laporanForm">
                        @csrf
                        
                        <div class="form-group">
                            <label class="font-weight-bold">Pilih Jenis Laporan</label>
                            <select name="type" class="form-control form-control-lg" id="jenisLaporan" required>
                                <option value="">-- Pilih Jenis Laporan --</option>
                                <optgroup label="Laporan Sanksi">
                                    <option value="pelaksanaan_sanksi">Pelaksanaan Sanksi (Saya)</option>
                                    <option value="tindak_lanjut">Tindak Lanjut Sanksi</option>
                                    <option value="siswa_dibina">Siswa yang Sedang Dibina</option>
                                </optgroup>
                                <optgroup label="Laporan Bimbingan">
                                    <option value="bimbingan">Bimbingan Konseling</option>
                                    <option value="perkembangan_perilaku">Perkembangan Perilaku Siswa</option>
                                    <option value="kasus_berat">Siswa Kasus Berat (Poin Tinggi)</option>
                                </optgroup>
                                <optgroup label="Laporan Rekap">
                                    <option value="rekap_bulanan">Rekap BK Bulanan</option>
                                    <option value="rekap_mingguan">Rekap BK Mingguan</option>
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

                        <!-- Filter Bulan -->
                        <div id="filterBulan" style="display:none;">
                            <div class="form-group">
                                <label>Pilih Bulan</label>
                                <input type="month" name="bulan" class="form-control" value="{{ date('Y-m') }}">
                            </div>
                        </div>

                        <!-- Filter Minggu -->
                        <div id="filterMinggu" style="display:none;">
                            <div class="form-group">
                                <label>Pilih Minggu</label>
                                <input type="week" name="minggu" class="form-control" value="{{ date('Y') }}-W{{ date('W') }}">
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
                        <li>Laporan hanya menampilkan data yang Anda tangani</li>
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
    document.getElementById('filterBulan').style.display = 'none';
    document.getElementById('filterMinggu').style.display = 'none';
    
    // Show relevant filters
    if (value === 'pelaksanaan_sanksi' || value === 'bimbingan') {
        document.getElementById('filterTanggal').style.display = 'block';
    } else if (value === 'rekap_bulanan') {
        document.getElementById('filterBulan').style.display = 'block';
    } else if (value === 'rekap_mingguan') {
        document.getElementById('filterMinggu').style.display = 'block';
    }
});
</script>
@endsection
