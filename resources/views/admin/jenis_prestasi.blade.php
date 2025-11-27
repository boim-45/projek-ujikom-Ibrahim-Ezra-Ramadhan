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
                    <h6 class="m-0 font-weight-bold text-primary">Data Jenis Prestasi</h6>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah Jenis Prestasi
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
                            <th>Nama Prestasi</th>
                            <th>Poin</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Penghargaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jenisPrestasiS as $key => $jp)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $jp->nama_prestasi }}</td>
                            <td><span class="badge badge-success">{{ $jp->poin }} Poin</span></td>
                            <td><span class="badge badge-info">{{ ucfirst($jp->kategori) }}</span></td>
                            <td>{{ $jp->deskripsi ?? '-' }}</td>
                            <td>{{ $jp->reward }}</td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sm" onclick='editJenisPrestasi(@json($jp))'>
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="/jenis_prestasi/{{ $jp->jenis_prestasi_id }}" style="display: inline;" onsubmit="return confirm('Yakin hapus jenis prestasi ini?')">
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
                <h5 class="modal-title">Tambah Jenis Prestasi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/jenis_prestasi">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Prestasi</label>
                        <input type="text" name="nama_prestasi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Poin</label>
                        <input type="number" name="poin" class="form-control" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <option value="akademik">Akademik</option>
                            <option value="non_akademik">Non-Akademik</option>
                        </select>
                    </div>
                    <div class="form-group">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
</div>
                    <div class="form-group">
    <label>Reward</label>
    <input type="text" name="reward" class="form-control" required>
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
                <h5 class="modal-title">Edit Jenis Prestasi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Prestasi</label>
                        <input type="text" name="nama_prestasi" id="editNamaPrestasi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Poin</label>
                        <input type="number" name="poin" id="editPoin" class="form-control" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" id="editKategori" class="form-control" required>
                            <option value="akademik">Akademik</option>
                            <option value="non_akademik">Non-Akademik</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Reward</label>
                        <input type="text" name="reward" id="editReward" class="form-control" required>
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
function editJenisPrestasi(data) {
    document.getElementById('editForm').action = '/jenis_prestasi/' + data.jenis_prestasi_id;
    document.getElementById('editNamaPrestasi').value = data.nama_prestasi;
    document.getElementById('editPoin').value = data.poin;
    document.getElementById('editKategori').value = data.kategori;
    document.getElementById('editDeskripsi').value = data.deskripsi || '';
    document.getElementById('editReward').value = data.reward;
    $('#editModal').modal('show');
}
</script>
@endsection