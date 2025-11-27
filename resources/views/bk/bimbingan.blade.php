@extends('bk.layout.bkmain')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Data Bimbingan Konseling</h6>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah Bimbingan
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Layanan</th>
                            <th>Topik</th>
                            <th>Guru BK</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bimbingans as $key => $bimbingan)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $bimbingan->tanggal_konseling ? $bimbingan->tanggal_konseling->format('d/m/Y') : '-' }}</td>
                            <td>{{ $bimbingan->siswa->nama_siswa }}</td>
                            <td>{{ $bimbingan->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $bimbingan->jenis_layanan }}</td>
                            <td>{{ $bimbingan->topik }}</td>
                            <td>{{ $bimbingan->guruKonselor->nama_guru ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $bimbingan->status == 'Selesai' ? 'success' : 'warning' }}">
                                    {{ $bimbingan->status }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editBimbingan({{ $bimbingan->bk_id }}, {{ $bimbingan->siswa_id }}, '{{ $bimbingan->jenis_layanan }}', '{{ $bimbingan->topik }}', '{{ $bimbingan->keluhan_masalah }}', '{{ $bimbingan->tindakan_solusi }}', '{{ $bimbingan->status }}', '{{ $bimbingan->tanggal_konseling ? $bimbingan->tanggal_konseling->format('Y-m-d') : '' }}')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="/bk/bimbingan/{{ $bimbingan->bk_id }}" style="display: inline;" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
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
                <h5 class="modal-title">Tambah Bimbingan</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/bk/bimbingan">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Siswa</label>
                        <select name="siswa_id" class="form-control" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->siswa_id }}">{{ $siswa->nama_siswa }} - {{ $siswa->kelas->nama_kelas ?? '-' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Konseling</label>
                        <input type="date" name="tanggal_konseling" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Layanan</label>
                        <select name="jenis_layanan" class="form-control" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Konseling Individual">Konseling Individual</option>
                            <option value="Konseling Kelompok">Konseling Kelompok</option>
                            <option value="Bimbingan Klasikal">Bimbingan Klasikal</option>
                            <option value="Konsultasi">Konsultasi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Topik</label>
                        <input type="text" name="topik" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Keluhan/Masalah</label>
                        <textarea name="keluhan_masalah" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Tindakan/Solusi</label>
                        <textarea name="tindakan_solusi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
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

<!-- Modal Edit -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Bimbingan</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Siswa</label>
                        <select name="siswa_id" id="editSiswa" class="form-control" required>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->siswa_id }}">{{ $siswa->nama_siswa }} - {{ $siswa->kelas->nama_kelas ?? '-' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Konseling</label>
                        <input type="date" name="tanggal_konseling" id="editTanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Layanan</label>
                        <select name="jenis_layanan" id="editJenis" class="form-control" required>
                            <option value="Konseling Individual">Konseling Individual</option>
                            <option value="Konseling Kelompok">Konseling Kelompok</option>
                            <option value="Bimbingan Klasikal">Bimbingan Klasikal</option>
                            <option value="Konsultasi">Konsultasi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Topik</label>
                        <input type="text" name="topik" id="editTopik" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Keluhan/Masalah</label>
                        <textarea name="keluhan_masalah" id="editKeluhan" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Tindakan/Solusi</label>
                        <textarea name="tindakan_solusi" id="editTindakan" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="editStatus" class="form-control" required>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editBimbingan(id, siswaId, jenisLayanan, topik, keluhan, tindakan, status, tanggal) {
    document.getElementById('editForm').action = '/bk/bimbingan/' + id;
    document.getElementById('editSiswa').value = siswaId;
    document.getElementById('editJenis').value = jenisLayanan;
    document.getElementById('editTopik').value = topik;
    document.getElementById('editKeluhan').value = keluhan;
    document.getElementById('editTindakan').value = tindakan;
    document.getElementById('editStatus').value = status;
    document.getElementById('editTanggal').value = tanggal;
    $('#editModal').modal('show');
}
</script>
@endsection