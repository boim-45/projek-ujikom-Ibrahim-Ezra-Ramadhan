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
                    <h6 class="m-0 font-weight-bold text-primary">Data Kelas</h6>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah Kelas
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
                            <th>Nama Kelas</th>
                            <th>Jurusan</th>
                            <th>Kapasitas</th>
                            <th>Wali Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kelas as $key => $k)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $k->nama_kelas }}</td>
                            <td><span class="badge badge-info">{{ $k->jurusan }}</span></td>
                            <td><span class="badge badge-success">{{ $k->kapasitas ?? 30 }} siswa</span></td>
                            <td>{{ $k->waliKelas->nama_lengkap ?? '-' }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editKelas({{ $k->kelas_id }}, '{{ $k->nama_kelas }}', '{{ $k->jurusan }}', {{ $k->kapasitas ?? 30 }}, {{ $k->wali_kelas_id ?? 'null' }})">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="/kelas/{{ $k->kelas_id }}" style="display: inline;" onsubmit="return confirm('Yakin hapus kelas ini?')">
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
                <h5 class="modal-title">Tambah Kelas</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/kelas">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: X PPLG 1" required>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" placeholder="Contoh: IPA, IPS, PPLG" required>
                    </div>
                    <div class="form-group">
                        <label>Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control" value="30" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Wali Kelas (Opsional)</label>
                        <select name="wali_kelas_id" class="form-control">
                            <option value="">Pilih Wali Kelas</option>
                            @foreach($waliKelas as $wali)
                                <option value="{{ $wali->user_id }}">{{ $wali->nama_lengkap }}</option>
                            @endforeach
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
                <h5 class="modal-title">Edit Kelas</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kelas</label>
                        <input type="text" name="nama_kelas" id="editNamaKelas" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" id="editJurusan" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kapasitas</label>
                        <input type="number" name="kapasitas" id="editKapasitas" class="form-control" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Wali Kelas (Opsional)</label>
                        <select name="wali_kelas_id" id="editWaliKelas" class="form-control">
                            <option value="">Pilih Wali Kelas</option>
                            @foreach($waliKelas as $wali)
                                <option value="{{ $wali->user_id }}">{{ $wali->nama_lengkap }}</option>
                            @endforeach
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
function editKelas(id, namaKelas, jurusan, kapasitas, waliKelasId) {
    document.getElementById('editForm').action = '/kelas/' + id;
    document.getElementById('editNamaKelas').value = namaKelas;
    document.getElementById('editJurusan').value = jurusan;
    document.getElementById('editKapasitas').value = kapasitas;
    document.getElementById('editWaliKelas').value = waliKelasId || '';
    $('#editModal').modal('show');
}
</script>
@endsection