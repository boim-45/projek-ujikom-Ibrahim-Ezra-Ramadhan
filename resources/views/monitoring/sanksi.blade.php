@php
    $user = auth()->user();
    if ($user->level == 'admin') {
        $layout = 'admin.layout.adminmain';
    } elseif ($user->level == 'kesiswaan') {
        $layout = 'kesiswaan.layout.kesiswaanmain';
    } elseif ($user->level == 'kepsek') {
        $layout = 'kepsek.layout.kepsekmain';
    } else {
        $layout = 'admin.layout.adminmain';
    }
@endphp
@extends($layout)
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Monitoring Sanksi Siswa</h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Sanksi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Total Poin</th>
                            <th>Kategori</th>
                            <th>Jenis Sanksi</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sanksis as $key => $sanksi)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $sanksi->pelanggaran->siswa->nama_siswa }}</td>
                            <td>{{ $sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td><span class="badge badge-danger">{{ $sanksi->total_poin }}</span></td>
                            <td>
                                @php
                                    $kategori = $sanksi->total_poin <= 5 ? 'Ringan' : ($sanksi->total_poin <= 15 ? 'Sedang' : 'Berat');
                                    $badgeColor = $sanksi->total_poin <= 5 ? 'info' : ($sanksi->total_poin <= 15 ? 'warning' : 'danger');
                                @endphp
                                <span class="badge badge-{{ $badgeColor }}">{{ $kategori }}</span>
                            </td>
                            <td>{{ $sanksi->jenis_sanksi }}</td>
                            <td>{{ $sanksi->tanggal_mulai ? $sanksi->tanggal_mulai->format('d/m/Y') : '-' }}</td>
                            <td>{{ $sanksi->tanggal_selesai ? $sanksi->tanggal_selesai->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $sanksi->status == 'selesai' ? 'success' : ($sanksi->status == 'dikerjakan' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($sanksi->status) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm" onclick="viewSanksi('{{ $sanksi->deskripsi_sanksi }}', '{{ $sanksi->catatan_pelaksanaan }}')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                @if($user->level == 'kesiswaan')
                                <button class="btn btn-warning btn-sm" onclick="editStatus({{ $sanksi->sanksi_id }}, '{{ $sanksi->status }}', '{{ $sanksi->catatan_pelaksanaan }}')">
                                    <i class="fas fa-edit"></i> Status
                                </button>
                                @endif
                                @if($user->level == 'admin')
                                <form action="/sanksi_siswa/{{ $sanksi->sanksi_id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus sanksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Sanksi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label><strong>Deskripsi Sanksi:</strong></label>
                    <p id="detailDeskripsi" class="form-control-plaintext"></p>
                </div>
                <div class="form-group">
                    <label><strong>Catatan Pelaksanaan:</strong></label>
                    <p id="detailCatatan" class="form-control-plaintext"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Status -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Status Sanksi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="editStatus" class="form-control" required>
                            <option value="terjadwal">Terjadwal</option>
                            <option value="dikerjakan">Dikerjakan</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Catatan Pelaksanaan</label>
                        <textarea name="catatan_pelaksanaan" id="editCatatan" class="form-control" rows="3"></textarea>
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
function viewSanksi(deskripsi, catatan) {
    document.getElementById('detailDeskripsi').textContent = deskripsi;
    document.getElementById('detailCatatan').textContent = catatan || 'Tidak ada catatan';
    $('#detailModal').modal('show');
}

function editStatus(id, status, catatan) {
    document.getElementById('editForm').action = '/sanksi_siswa/' + id;
    document.getElementById('editStatus').value = status;
    document.getElementById('editCatatan').value = catatan || '';
    $('#editModal').modal('show');
}
</script>
@endsection