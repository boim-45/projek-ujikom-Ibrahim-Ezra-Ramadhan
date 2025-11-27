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
                    <h6 class="m-0 font-weight-bold text-primary">Data Tahun Ajaran</h6>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                        <i class="fas fa-plus-circle"></i> Tambah Tahun Ajaran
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
                            <th>Kode</th>
                            <th>Tahun Ajaran</th>
                            <th>Semester</th>
                            <th>Status</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tahunAjarans as $key => $ta)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $ta->kode_tahun }}</td>
                            <td>{{ $ta->tahun_ajaran }}</td>
                            <td><span class="badge badge-info">Semester {{ $ta->semester }}</span></td>
                            <td>
                                @if($ta->status_aktif)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>{{ $ta->tanggal_mulai->format('d/m/Y') }}</td>
                            <td>{{ $ta->tanggal_selesai->format('d/m/Y') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editTahunAjaran({{ $ta->tahun_ajaran_id }}, '{{ $ta->kode_tahun }}', '{{ $ta->tahun_ajaran }}', '{{ $ta->semester }}', {{ $ta->status_aktif ? 'true' : 'false' }}, '{{ $ta->tanggal_mulai->format('Y-m-d') }}', '{{ $ta->tanggal_selesai->format('Y-m-d') }}')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="/tahun_ajaran/{{ $ta->tahun_ajaran_id }}" style="display: inline;" onsubmit="return confirm('Yakin hapus tahun ajaran ini?')">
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
                <h5 class="modal-title">Tambah Tahun Ajaran</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="/tahun_ajaran">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Tahun</label>
                        <input type="text" name="kode_tahun" class="form-control" placeholder="Contoh: TA2025" required>
                    </div>
                    <div class="form-group">
                        <label>Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2025/2026" required>
                    </div>
                    <div class="form-group">
                        <label>Semester</label>
                        <select name="semester" class="form-control" required>
                            <option value="">Pilih Semester</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="status_aktif" value="1" class="form-check-input">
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
                <h5 class="modal-title">Edit Tahun Ajaran</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Tahun</label>
                        <input type="text" name="kode_tahun" id="editKode" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" id="editTahun" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Semester</label>
                        <select name="semester" id="editSemester" class="form-control" required>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="editTanggalMulai" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" id="editTanggalSelesai" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="status_aktif" value="1" id="editStatusAktif" class="form-check-input">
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
function editTahunAjaran(id, kode, tahun, semester, statusAktif, tanggalMulai, tanggalSelesai) {
    document.getElementById('editForm').action = '/tahun_ajaran/' + id;
    document.getElementById('editKode').value = kode;
    document.getElementById('editTahun').value = tahun;
    document.getElementById('editSemester').value = semester;
    document.getElementById('editStatusAktif').checked = statusAktif;
    document.getElementById('editTanggalMulai').value = tanggalMulai;
    document.getElementById('editTanggalSelesai').value = tanggalSelesai;
    $('#editModal').modal('show');
}
</script>
@endsection