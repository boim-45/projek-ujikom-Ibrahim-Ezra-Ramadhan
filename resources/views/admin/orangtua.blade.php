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
                    <h6 class="m-0 font-weight-bold text-primary">Data Orang Tua</h6>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah Orang Tua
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
                            <th>Nama Orang Tua</th>
                            <th>Hubungan</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Pekerjaan</th>
                            <th>Pendidikan</th>
                            <th>No Telp</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orangtuas as $key => $o)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $o->nama_orangtua }}</td>
                            <td>
                                <span class="badge badge-{{ $o->hubungan == 'ayah' ? 'primary' : ($o->hubungan == 'ibu' ? 'success' : 'info') }}">
                                    {{ ucfirst($o->hubungan) }}
                                </span>
                            </td>
                            <td>{{ $o->siswa->nama_siswa ?? '-' }}</td>
                            <td>{{ $o->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $o->pekerjaan }}</td>
                            <td>{{ $o->pendidikan }}</td>
                            <td>{{ $o->no_telp }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editOrangtua({{ $o->orangtua_id }}, {{ $o->user_id }}, {{ $o->siswa_id }}, '{{ $o->hubungan }}', '{{ $o->nama_orangtua }}', '{{ $o->pekerjaan }}', '{{ $o->pendidikan }}', '{{ $o->no_telp }}', '{{ $o->alamat }}')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="/orangtua/{{ $o->orangtua_id }}" style="display: inline;" onsubmit="return confirm('Yakin hapus data orang tua ini?')">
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
                <h5 class="modal-title">Tambah Data Orang Tua</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/orangtua">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>User Account</label>
                                <select name="user_id" class="form-control" required>
                                    <option value="">Pilih User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->user_id }}">{{ $user->username }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Siswa</label>
                                <select name="siswa_id" class="form-control" required>
                                    <option value="">Pilih Siswa</option>
                                    @foreach($siswas as $siswa)
                                        <option value="{{ $siswa->siswa_id }}">{{ $siswa->nama_siswa }} - {{ $siswa->kelas->nama_kelas ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hubungan</label>
                                <select name="hubungan" class="form-control" required>
                                    <option value="">Pilih Hubungan</option>
                                    <option value="ayah">Ayah</option>
                                    <option value="ibu">Ibu</option>
                                    <option value="wali">Wali</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Orang Tua</label>
                                <input type="text" name="nama_orangtua" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pendidikan</label>
                                <input type="text" name="pendidikan" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No Telp</label>
                                <input type="text" name="no_telp" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" required></textarea>
                            </div>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data Orang Tua</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>User Account</label>
                                <select name="user_id" id="editUserId" class="form-control" required>
                                    @foreach($users as $user)
                                        <option value="{{ $user->user_id }}">{{ $user->username }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Siswa</label>
                                <select name="siswa_id" id="editSiswaId" class="form-control" required>
                                    @foreach($siswas as $siswa)
                                        <option value="{{ $siswa->siswa_id }}">{{ $siswa->nama_siswa }} - {{ $siswa->kelas->nama_kelas ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hubungan</label>
                                <select name="hubungan" id="editHubungan" class="form-control" required>
                                    <option value="ayah">Ayah</option>
                                    <option value="ibu">Ibu</option>
                                    <option value="wali">Wali</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Orang Tua</label>
                                <input type="text" name="nama_orangtua" id="editNama" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan" id="editPekerjaan" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pendidikan</label>
                                <input type="text" name="pendidikan" id="editPendidikan" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No Telp</label>
                                <input type="text" name="no_telp" id="editNoTelp" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="alamat" id="editAlamat" class="form-control" rows="3" required></textarea>
                            </div>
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
function editOrangtua(id, userId, siswaId, hubungan, nama, pekerjaan, pendidikan, noTelp, alamat) {
    document.getElementById('editForm').action = '/orangtua/' + id;
    document.getElementById('editUserId').value = userId;
    document.getElementById('editSiswaId').value = siswaId;
    document.getElementById('editHubungan').value = hubungan;
    document.getElementById('editNama').value = nama;
    document.getElementById('editPekerjaan').value = pekerjaan;
    document.getElementById('editPendidikan').value = pendidikan;
    document.getElementById('editNoTelp').value = noTelp;
    document.getElementById('editAlamat').value = alamat;
    $('#editModal').modal('show');
}
</script>
@endsection