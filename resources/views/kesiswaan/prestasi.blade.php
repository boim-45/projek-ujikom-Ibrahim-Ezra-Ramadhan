@extends('kesiswaan.layout.kesiswaanmain')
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
                    <h6 class="m-0 font-weight-bold text-primary">Data Prestasi Siswa</h6>
                </div>
                <div class="col-md-4">
                    <form method="GET" action="{{ route('kesiswaan.prestasi') }}" id="filterForm">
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
                        <i class="fas fa-plus-circle"></i> Tambah Prestasi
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
                    Menampilkan data prestasi untuk tahun ajaran: <strong>{{ $selectedTahun->tahun_ajaran }} - {{ $selectedTahun->semester }}</strong>
                    ({{ $prestasis->count() }} data)
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Menampilkan semua data prestasi ({{ $prestasis->count() }} data)
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Prestasi</th>
                            <th>Tahun Ajaran</th>
                            <th>Tingkat</th>
                            <th>Poin</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasis as $index => $prestasi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $prestasi->siswa->nama_siswa }}</td>
                            <td>{{ $prestasi->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $prestasi->jenisPrestasi->nama_prestasi }}</td>
                            <td><small>{{ $prestasi->tahunAjaran->tahun_ajaran }} - {{ $prestasi->tahunAjaran->semester }}</small></td>
                            <td><span class="badge badge-info">{{ ucfirst($prestasi->tingkat) }}</span></td>
                            <td><span class="badge badge-success">{{ $prestasi->poin }}</span></td>
                            <td>{{ $prestasi->tanggal->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : ($prestasi->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($prestasi->status_verifikasi) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm" onclick="showDetail('{{ $prestasi->siswa->nama_siswa }}', '{{ $prestasi->siswa->kelas->nama_kelas }}', '{{ $prestasi->jenisPrestasi->nama_prestasi }}', '{{ $prestasi->tingkat }}', '{{ $prestasi->penghargaan }}', '{{ $prestasi->keterangan }}', '{{ $prestasi->tanggal->format('d/m/Y') }}')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center">Belum ada data prestasi</td>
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
                <h5 class="modal-title">Tambah Prestasi Siswa</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="{{ route('kesiswaan.prestasi.store') }}" enctype="multipart/form-data">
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
                                <label>Jenis Prestasi</label>
                                <select name="jenis_prestasi_id" class="form-control" required>
                                    <option value="">Pilih Jenis Prestasi</option>
                                    @foreach($jenisPrestasiList as $jenis)
                                        <option value="{{ $jenis->jenis_prestasi_id }}">{{ $jenis->nama_prestasi }} ({{ $jenis->poin }} poin)</option>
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
                                <label>Tingkat</label>
                                <select name="tingkat" class="form-control" required>
                                    <option value="">Pilih Tingkat</option>
                                    <option value="sekolah">Sekolah</option>
                                    <option value="kecamatan">Kecamatan</option>
                                    <option value="kabupaten">Kabupaten</option>
                                    <option value="provinsi">Provinsi</option>
                                    <option value="nasional">Nasional</option>
                                    <option value="internasional">Internasional</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Prestasi</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Penghargaan</label>
                                <input type="text" name="penghargaan" class="form-control" placeholder="Contoh: Juara 1, Medali Emas" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Bukti Dokumen (Opsional)</label>
                        <input type="file" name="bukti_dokumen" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="form-text text-muted">Format: PDF, JPG, JPEG, PNG (Max: 2MB)</small>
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
                <h5 class="modal-title">Detail Prestasi</h5>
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
                        <td><strong>Jenis Prestasi</strong></td>
                        <td>:</td>
                        <td id="detailJenis"></td>
                    </tr>
                    <tr>
                        <td><strong>Tingkat</strong></td>
                        <td>:</td>
                        <td id="detailTingkat"></td>
                    </tr>
                    <tr>
                        <td><strong>Penghargaan</strong></td>
                        <td>:</td>
                        <td id="detailPenghargaan"></td>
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
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function showDetail(siswa, kelas, jenis, tingkat, penghargaan, keterangan, tanggal) {
    document.getElementById('detailSiswa').textContent = siswa;
    document.getElementById('detailKelas').textContent = kelas;
    document.getElementById('detailJenis').textContent = jenis;
    document.getElementById('detailTingkat').textContent = tingkat;
    document.getElementById('detailPenghargaan').textContent = penghargaan;
    document.getElementById('detailTanggal').textContent = tanggal;
    document.getElementById('detailKeterangan').textContent = keterangan;
    
    $('#detailModal').modal('show');
}
</script>
@endsection