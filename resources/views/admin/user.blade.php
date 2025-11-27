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
                    <h6 class="m-0 font-weight-bold text-primary">Manajemen User</h6>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah User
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
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Level</th>
                            <th>Status</th>
                            <th>Can Verify</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $key => $user)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->nama_lengkap }}</td>
                            <td><span class="badge badge-info">{{ ucfirst($user->level) }}</span></td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Non Aktif</span>
                                @endif
                            </td>
                            <td>
                                @if($user->can_verify)
                                    <span class="badge badge-success">Ya</span>
                                @else
                                    <span class="badge badge-secondary">Tidak</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editUser({{ $user->user_id }}, '{{ $user->username }}', '{{ $user->nama_lengkap }}', '{{ $user->level }}', {{ $user->is_active ? 'true' : 'false' }}, {{ $user->can_verify ? 'true' : 'false' }})">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="/user/{{ $user->user_id }}" style="display: inline;" onsubmit="return confirm('Yakin hapus user ini?')">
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
                <h5 class="modal-title">Tambah User</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/user">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Level</label>
                        <select name="level" id="addLevel" class="form-control" required>
                            <option value="">Pilih Level</option>
                            <option value="admin">Admin</option>
                            <option value="ortu">Orang Tua</option>
                            <option value="siswa">Siswa</option>
                            <option value="wali">Wali Kelas</option>
                            <option value="kesiswaan">Kesiswaan</option>
                            <option value="bk">BK</option>
                            <option value="kepsek">Kepala Sekolah</option>
                            <option value="guru">Guru</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" checked>
                            <label class="form-check-label">Status Aktif</label>
                        </div>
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
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" id="editUsername" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="editNamaLengkap" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Level</label>
                        <select name="level" id="editLevel" class="form-control" required>
                            <option value="admin">Admin</option>
                            <option value="ortu">Orang Tua</option>
                            <option value="siswa">Siswa</option>
                            <option value="wali">Wali Kelas</option>
                            <option value="kesiswaan">Kesiswaan</option>
                            <option value="bk">BK</option>
                            <option value="kepsek">Kepala Sekolah</option>
                            <option value="guru">Guru</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" id="editIsActive" class="form-check-input">
                            <label class="form-check-label">Status Aktif</label>
                        </div>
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
function editUser(id, username, namaLengkap, level, isActive, canVerify) {
    document.getElementById('editForm').action = '/user/' + id;
    document.getElementById('editUsername').value = username;
    document.getElementById('editNamaLengkap').value = namaLengkap;
    document.getElementById('editLevel').value = level;
    document.getElementById('editIsActive').checked = isActive;
    $('#editModal').modal('show');
}
</script>
@endsection