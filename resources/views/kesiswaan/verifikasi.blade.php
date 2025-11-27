@extends('kesiswaan.layout.kesiswaanmain')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <!-- Filter Tahun Ajaran -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Verifikasi</h6>
                </div>
                <div class="col-md-6">
                    <form method="GET" action="{{ route('kesiswaan.verifikasi') }}" id="filterForm">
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
            </div>
        </div>
    </div>
    
    <!-- Pelanggaran Pending -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Verifikasi Pelanggaran ({{ $pelanggaranPending->count() }} data)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Tahun Ajaran</th>
                            <th>Tanggal</th>
                            <th>Guru Pencatat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggaranPending as $index => $pelanggaran)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $pelanggaran->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                            <td><small>{{ $pelanggaran->tahunAjaran->tahun_ajaran }} - {{ $pelanggaran->tahunAjaran->semester }}</small></td>
                            <td>{{ $pelanggaran->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $pelanggaran->guruPencatat->nama_guru }}</td>
                            <td>
                                <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : ($pelanggaran->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($pelanggaran->status_verifikasi) }}
                                </span>
                            </td>
                            <td>
                                @if($pelanggaran->status_verifikasi == 'pending')
                                    <button class="btn btn-success btn-sm" onclick="verifikasi('pelanggaran', {{ $pelanggaran->pelanggaran_id }}, 'verified')">
                                        <i class="fas fa-check"></i> Terima
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="verifikasi('pelanggaran', {{ $pelanggaran->pelanggaran_id }}, 'rejected')">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                @else
                                    <span class="badge badge-{{ $pelanggaran->status_verifikasi == 'verified' ? 'success' : 'danger' }}">
                                        {{ $pelanggaran->status_verifikasi == 'verified' ? 'Terverifikasi' : 'Ditolak' }}
                                    </span>
                                @endif
                                <button class="btn btn-info btn-sm" onclick="showDetailPelanggaran('{{ $pelanggaran->siswa->nama_siswa }}', '{{ $pelanggaran->siswa->kelas->nama_kelas }}', '{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}', '{{ $pelanggaran->keterangan }}', '{{ $pelanggaran->tanggal->format('d/m/Y') }}', '{{ $pelanggaran->bukti_foto }}')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data pelanggaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Prestasi Pending -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Verifikasi Prestasi ({{ $prestasiPending->count() }} data)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Prestasi</th>
                            <th>Tahun Ajaran</th>
                            <th>Tanggal</th>
                            <th>Guru Pencatat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasiPending as $index => $prestasi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $prestasi->siswa->nama_siswa }}</td>
                            <td>{{ $prestasi->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $prestasi->jenisPrestasi->nama_prestasi }}</td>
                            <td><small>{{ $prestasi->tahunAjaran->tahun_ajaran }} - {{ $prestasi->tahunAjaran->semester }}</small></td>
                            <td>{{ $prestasi->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $prestasi->guruPencatat->nama_guru }}</td>
                            <td>
                                <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : ($prestasi->status_verifikasi == 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($prestasi->status_verifikasi) }}
                                </span>
                            </td>
                            <td>
                                @if($prestasi->status_verifikasi == 'pending')
                                    <button class="btn btn-success btn-sm" onclick="verifikasi('prestasi', {{ $prestasi->prestasi_id }}, 'verified')">
                                        <i class="fas fa-check"></i> Terima
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="verifikasi('prestasi', {{ $prestasi->prestasi_id }}, 'rejected')">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                @else
                                    <span class="badge badge-{{ $prestasi->status_verifikasi == 'verified' ? 'success' : 'danger' }}">
                                        {{ $prestasi->status_verifikasi == 'verified' ? 'Terverifikasi' : 'Ditolak' }}
                                    </span>
                                @endif
                                <button class="btn btn-info btn-sm" onclick="showDetailPrestasi('{{ $prestasi->siswa->nama_siswa }}', '{{ $prestasi->siswa->kelas->nama_kelas }}', '{{ $prestasi->jenisPrestasi->nama_prestasi }}', '{{ $prestasi->tingkat }}', '{{ $prestasi->penghargaan }}', '{{ $prestasi->keterangan }}', '{{ $prestasi->tanggal->format('d/m/Y') }}')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data prestasi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Verifikasi -->
<div class="modal fade" id="verifikasiModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="verifikasiTitle">Verifikasi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="verifikasiForm" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="status" id="verifikasiStatus">
                    <div class="form-group">
                        <label>Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan verifikasi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="verifikasiSubmit">Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Pelanggaran -->
<div class="modal fade" id="detailPelanggaranModal">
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
                        <td id="detailPelanggaranSiswa"></td>
                    </tr>
                    <tr>
                        <td><strong>Kelas</strong></td>
                        <td>:</td>
                        <td id="detailPelanggaranKelas"></td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Pelanggaran</strong></td>
                        <td>:</td>
                        <td id="detailPelanggaranJenis"></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal</strong></td>
                        <td>:</td>
                        <td id="detailPelanggaranTanggal"></td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td>:</td>
                        <td id="detailPelanggaranKeterangan"></td>
                    </tr>
                    <tr id="buktiPelanggaranRow" style="display: none;">
                        <td><strong>Bukti Foto</strong></td>
                        <td>:</td>
                        <td><img id="detailPelanggaranBukti" src="" alt="Bukti" style="max-width: 200px;"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Prestasi -->
<div class="modal fade" id="detailPrestasiModal">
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
                        <td id="detailPrestasiSiswa"></td>
                    </tr>
                    <tr>
                        <td><strong>Kelas</strong></td>
                        <td>:</td>
                        <td id="detailPrestasiKelas"></td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Prestasi</strong></td>
                        <td>:</td>
                        <td id="detailPrestasiJenis"></td>
                    </tr>
                    <tr>
                        <td><strong>Tingkat</strong></td>
                        <td>:</td>
                        <td id="detailPrestasiTingkat"></td>
                    </tr>
                    <tr>
                        <td><strong>Penghargaan</strong></td>
                        <td>:</td>
                        <td id="detailPrestasiPenghargaan"></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal</strong></td>
                        <td>:</td>
                        <td id="detailPrestasiTanggal"></td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td>:</td>
                        <td id="detailPrestasiKeterangan"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function verifikasi(type, id, status) {
    const modal = $('#verifikasiModal');
    const form = $('#verifikasiForm');
    const title = $('#verifikasiTitle');
    const submit = $('#verifikasiSubmit');
    
    // Set form action
    form.attr('action', `/kesiswaan/verifikasi/${type}/${id}`);
    
    // Set status
    $('#verifikasiStatus').val(status);
    
    // Set title and button
    if (status === 'verified') {
        title.text(`Terima ${type.charAt(0).toUpperCase() + type.slice(1)}`);
        submit.removeClass('btn-danger').addClass('btn-success').text('Terima');
    } else {
        title.text(`Tolak ${type.charAt(0).toUpperCase() + type.slice(1)}`);
        submit.removeClass('btn-success').addClass('btn-danger').text('Tolak');
    }
    
    modal.modal('show');
}

function showDetailPelanggaran(siswa, kelas, jenis, keterangan, tanggal, bukti) {
    document.getElementById('detailPelanggaranSiswa').textContent = siswa;
    document.getElementById('detailPelanggaranKelas').textContent = kelas;
    document.getElementById('detailPelanggaranJenis').textContent = jenis;
    document.getElementById('detailPelanggaranTanggal').textContent = tanggal;
    document.getElementById('detailPelanggaranKeterangan').textContent = keterangan;
    
    if (bukti) {
        document.getElementById('detailPelanggaranBukti').src = '/uploads/bukti_pelanggaran/' + bukti;
        document.getElementById('buktiPelanggaranRow').style.display = 'table-row';
    } else {
        document.getElementById('buktiPelanggaranRow').style.display = 'none';
    }
    
    $('#detailPelanggaranModal').modal('show');
}

function showDetailPrestasi(siswa, kelas, jenis, tingkat, penghargaan, keterangan, tanggal) {
    document.getElementById('detailPrestasiSiswa').textContent = siswa;
    document.getElementById('detailPrestasiKelas').textContent = kelas;
    document.getElementById('detailPrestasiJenis').textContent = jenis;
    document.getElementById('detailPrestasiTingkat').textContent = tingkat;
    document.getElementById('detailPrestasiPenghargaan').textContent = penghargaan;
    document.getElementById('detailPrestasiTanggal').textContent = tanggal;
    document.getElementById('detailPrestasiKeterangan').textContent = keterangan;
    
    $('#detailPrestasiModal').modal('show');
}
</script>
@endsection