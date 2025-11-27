@extends('guru.layout.gurumain')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row g-4">
                <div class="col-md-4">
                    <h6 class="m-0 font-weight-bold text-primary">Data Pelanggaran Siswa</h6>
                </div>
                <div class="col-md-4">
                    <form method="GET" action="/guru/pelanggaran" id="filterForm">
                        <select name="tahun_ajaran_id" class="form-control" onchange="document.getElementById('filterForm').submit()">
                            <option value="">Semua Tahun Ajaran</option>
                            @foreach($tahunAjarans as $tahun)
                                <option value="{{ $tahun->tahun_ajaran_id }}" {{ $selectedTahunAjaran == $tahun->tahun_ajaran_id ? 'selected' : '' }}>
                                    {{ $tahun->tahun_ajaran }} - {{ $tahun->semester }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="col-md-4" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah Pelanggaran
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($selectedTahunAjaran)
                @php
                    $selectedTahun = $tahunAjarans->where('tahun_ajaran_id', $selectedTahunAjaran)->first();
                @endphp
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Menampilkan data pelanggaran untuk tahun ajaran: <strong>{{ $selectedTahun->tahun_ajaran }} - {{ $selectedTahun->semester }}</strong>
                    ({{ $pelanggarans->count() }} data)
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Menampilkan semua data pelanggaran ({{ $pelanggarans->count() }} data)
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Tahun Ajaran</th>
                            <th>Poin</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggarans as $index => $pelanggaran)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $pelanggaran->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td><small>{{ $pelanggaran->tahunAjaran->tahun_ajaran }} - {{ $pelanggaran->tahunAjaran->semester }}</small></td>
                            <td><span class="badge badge-danger">{{ $pelanggaran->poin }}</span></td>
                            <td>{{ $pelanggaran->tanggal->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : ($pelanggaran->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($pelanggaran->status_verifikasi) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm" onclick="showDetail('{{ $pelanggaran->siswa->nama_siswa }}', '{{ $pelanggaran->siswa->kelas->nama_kelas }}', '{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}', '{{ $pelanggaran->keterangan }}', '{{ $pelanggaran->tanggal->format('d/m/Y') }}', '{{ $pelanggaran->bukti_foto }}')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada data pelanggaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pelanggaran Siswa</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/guru/pelanggaran" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Siswa</label>
                                <select name="siswa_id" class="form-control" required>
                                    <option value="">Pilih Siswa</option>
                                    @foreach($siswas as $siswa)
                                        <option value="{{ $siswa->siswa_id }}">{{ $siswa->nama_siswa }} - {{ $siswa->kelas->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Pelanggaran</label>
                                <select name="jenis_pelanggaran_id" class="form-control" required>
                                    <option value="">Pilih Jenis Pelanggaran</option>
                                    @foreach($jenisPelanggarans as $jenis)
                                        <option value="{{ $jenis->jenis_pelanggaran_id }}">{{ $jenis->nama_pelanggaran }} ({{ $jenis->poin }} poin)</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tahun Ajaran</label>
                                <select name="tahun_ajaran_id" class="form-control" required>
                                    <option value="">Pilih Tahun Ajaran</option>
                                    @foreach($tahunAjarans as $tahun)
                                        <option value="{{ $tahun->tahun_ajaran_id }}" {{ $tahun->status_aktif ? 'selected' : '' }}>
                                            {{ $tahun->tahun_ajaran }} - {{ $tahun->semester }}
                                            {{ $tahun->status_aktif ? '(Aktif)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Pelanggaran</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Bukti Foto (Opsional)</label>
                        <input type="file" name="bukti_foto" class="form-control-file" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pelanggaran</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Siswa</strong></td>
                        <td>:</td>
                        <td id="detailSiswa"></td>
                    </tr>
                    <tr>
                        <td><strong>Kelas</strong></td>
                        <td>:</td>
                        <td id="detailKelas"></td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Pelanggaran</strong></td>
                        <td>:</td>
                        <td id="detailJenis"></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal</strong></td>
                        <td>:</td>
                        <td id="detailTanggal"></td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td>:</td>
                        <td id="detailKeterangan"></td>
                    </tr>
                    <tr id="buktiRow" style="display: none;">
                        <td><strong>Bukti Foto</strong></td>
                        <td>:</td>
                        <td><img id="detailBukti" src="" alt="Bukti" style="max-width: 200px;"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function showDetail(siswa, kelas, jenis, keterangan, tanggal, bukti) {
    document.getElementById('detailSiswa').textContent = siswa;
    document.getElementById('detailKelas').textContent = kelas;
    document.getElementById('detailJenis').textContent = jenis;
    document.getElementById('detailTanggal').textContent = tanggal;
    document.getElementById('detailKeterangan').textContent = keterangan;
    
    if (bukti) {
        document.getElementById('detailBukti').src = '/uploads/bukti_pelanggaran/' + bukti;
        document.getElementById('buktiRow').style.display = 'table-row';
    } else {
        document.getElementById('buktiRow').style.display = 'none';
    }
    
    $('#detailModal').modal('show');
}
</script>
@endsection
