@extends('admin.layout.adminmain')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Data Jenis Pelanggaran</h6>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah Jenis Pelanggaran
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
                            <th>Nama Pelanggaran</th>
                            <th>Poin</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Sanksi Rekomendasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jenisPelanggarans as $key => $jp)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $jp->nama_pelanggaran }}</td>
                            <td><span class="badge badge-danger">{{ $jp->poin }} Poin</span></td>
                            <td><span class="badge badge-{{ $jp->kategori == 'ringan' ? 'success' : ($jp->kategori == 'sedang' ? 'warning' : 'danger') }}">{{ ucfirst($jp->kategori) }}</span></td>
                            <td>{{ $jp->deskripsi ?? '-' }}</td>
                            <td>{{ $jp->sanksi_rekomendasi }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editJenisPelanggaran({{ $jp->jenis_pelanggaran_id }}, '{{ $jp->nama_pelanggaran }}', {{ $jp->poin }}, '{{ $jp->kategori }}', '{{ $jp->deskripsi }}', '{{ $jp->sanksi_rekomendasi }}')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="/jenis_pelanggaran/{{ $jp->jenis_pelanggaran_id }}" style="display: inline;" onsubmit="return confirm('Yakin hapus jenis pelanggaran ini?')">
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Jenis Pelanggaran</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/jenis_pelanggaran">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Pelanggaran</label>
                        <input type="text" name="nama_pelanggaran" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Poin</label>
                        <input type="number" name="poin" class="form-control" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <option value="ringan">Ringan</option>
                            <option value="sedang">Sedang</option>
                            <option value="berat">Berat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Sanksi Rekomendasi</label>
                        <textarea name="sanksi_rekomendasi" class="form-control" rows="3" required></textarea>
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Jenis Pelanggaran</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Pelanggaran</label>
                        <input type="text" name="nama_pelanggaran" id="editNamaPelanggaran" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Poin</label>
                        <input type="number" name="poin" id="editPoin" class="form-control" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" id="editKategori" class="form-control" required>
                            <option value="ringan">Ringan</option>
                            <option value="sedang">Sedang</option>
                            <option value="berat">Berat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Sanksi Rekomendasi</label>
                        <textarea name="sanksi_rekomendasi" id="editSanksiRekomendasi" class="form-control" rows="3" required></textarea>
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
function editJenisPelanggaran(id, nama, poin, kategori, deskripsi, sanksi) {
    document.getElementById('editForm').action = '/jenis_pelanggaran/' + id;
    document.getElementById('editNamaPelanggaran').value = nama;
    document.getElementById('editPoin').value = poin;
    document.getElementById('editKategori').value = kategori;
    document.getElementById('editDeskripsi').value = deskripsi;
    document.getElementById('editSanksiRekomendasi').value = sanksi;
    $('#editModal').modal('show');
}
</script>
@endsection