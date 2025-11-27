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
                    <h6 class="m-0 font-weight-bold text-primary">Data Guru</h6>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah Guru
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
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Jenis Kelamin</th>
                            <th>Bidang Studi</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gurus as $key => $guru)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $guru->nip }}</td>
                            <td>{{ $guru->user->nama_lengkap ?? '-' }}</td>
                            <td><span class="badge badge-{{ $guru->jenis_kelamin == 'L' ? 'primary' : 'pink' }}">{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span></td>
                            <td>{{ $guru->bidang_studi }}</td>
                            <td>{{ $guru->email }}</td>
                            <td><span class="badge badge-{{ $guru->status == 'aktif' ? 'success' : 'danger' }}">{{ ucfirst($guru->status) }}</span></td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editGuru({{ $guru->guru_id }}, '{{ $guru->nip }}', '{{ $guru->jenis_kelamin }}', '{{ $guru->bidang_studi }}', '{{ $guru->email }}', '{{ $guru->no_telp }}', {{ $guru->user_id ?? 'null' }}, '{{ $guru->status }}')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="/guru/{{ $guru->guru_id }}" style="display: inline;" onsubmit="return confirm('Yakin hapus guru ini?')">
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
                <h5 class="modal-title">Tambah Guru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/guru">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" name="nip" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>User Account</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">Pilih User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->user_id }}">{{ $user->nama_lengkap }} ({{ $user->username }}) - {{ ucfirst($user->level) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bidang Studi</label>
                        <input type="text" name="bidang_studi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="">Pilih Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="non_aktif">Non Aktif</option>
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Guru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" name="nip" id="editNip" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>User Account</label>
                        <select name="user_id" id="editUser" class="form-control" required>
                            <option value="">Pilih User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->user_id }}">{{ $user->nama_lengkap }} ({{ $user->username }}) - {{ ucfirst($user->level) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="editJenisKelamin" class="form-control" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bidang Studi</label>
                        <input type="text" name="bidang_studi" id="editBidang" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" id="editEmail" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telp" id="editNoTelp" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="editStatus" class="form-control" required>
                            <option value="aktif">Aktif</option>
                            <option value="non_aktif">Non Aktif</option>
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
function editGuru(id, nip, jenisKelamin, bidang, email, noTelp, userId, status) {
    document.getElementById('editForm').action = '/guru/' + id;
    document.getElementById('editNip').value = nip;
    document.getElementById('editUser').value = userId || '';
    document.getElementById('editJenisKelamin').value = jenisKelamin;
    document.getElementById('editBidang').value = bidang;
    document.getElementById('editEmail').value = email;
    document.getElementById('editNoTelp').value = noTelp;
    document.getElementById('editStatus').value = status;
    $('#editModal').modal('show');
}
</script>
@endsection