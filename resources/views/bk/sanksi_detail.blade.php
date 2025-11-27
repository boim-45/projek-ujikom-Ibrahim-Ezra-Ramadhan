@extends('bk.layout.bkmain')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Sanksi</h6>
                    <a href="/bk/sanksi" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="150">Siswa</th>
                                    <td>{{ $sanksi->pelanggaran->siswa->nama_siswa }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>{{ $sanksi->pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Sanksi</th>
                                    <td><span class="badge badge-danger">{{ $sanksi->jenis_sanksi }}</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="150">Tanggal Mulai</th>
                                    <td>{{ $sanksi->tanggal_mulai->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Selesai</th>
                                    <td>{{ $sanksi->tanggal_selesai ? $sanksi->tanggal_selesai->format('d/m/Y') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Status Sanksi</th>
                                    <td>
                                        @if($sanksi->status == 'direncanakan')
                                            <span class="badge badge-warning">Direncanakan</span>
                                        @elseif($sanksi->status == 'proses')
                                            <span class="badge badge-info">Proses</span>
                                        @elseif($sanksi->status == 'selesai')
                                            <span class="badge badge-success">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Deskripsi Sanksi:</strong>
                        <p>{{ $sanksi->deskripsi_sanksi }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Pelaksanaan Sanksi</h6>
                    <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#tambahPelaksanaanModal">
                        <i class="fas fa-plus"></i> Tambah Pelaksanaan
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                    <th>Bukti</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sanksi->pelaksanaanSanksi as $key => $pelaksanaan)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $pelaksanaan->tanggal_pelaksanaan->format('d/m/Y') }}</td>
                                    <td>{{ $pelaksanaan->deskripsi_pelaksanaan }}</td>
                                    <td>
                                        @if($pelaksanaan->status == 'terjadwal')
                                            <span class="badge badge-secondary">Terjadwal</span>
                                        @elseif($pelaksanaan->status == 'proses')
                                            <span class="badge badge-info">Proses</span>
                                        @elseif($pelaksanaan->status == 'tuntas')
                                            <span class="badge badge-success">Tuntas</span>
                                        @elseif($pelaksanaan->status == 'dijadwal_ulang')
                                            <span class="badge badge-warning">Dijadwal Ulang</span>
                                        @endif
                                    </td>
                                    <td>{{ $pelaksanaan->catatan ?? '-' }}</td>
                                    <td>
                                        @if($pelaksanaan->bukti_pelaksanaan)
                                            <a href="{{ asset('uploads/bukti_sanksi/'.$pelaksanaan->bukti_pelaksanaan) }}" target="_blank" class="btn btn-sm btn-info">
                                                <i class="fas fa-image"></i> Lihat
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editPelaksanaanModal{{ $pelaksanaan->pelaksanaan_id }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                                
                                <!-- Modal Edit Pelaksanaan -->
                                <div class="modal fade" id="editPelaksanaanModal{{ $pelaksanaan->pelaksanaan_id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="/bk/sanksi/pelaksanaan/{{ $pelaksanaan->pelaksanaan_id }}" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Pelaksanaan Sanksi</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Tanggal Pelaksanaan</label>
                                                        <input type="date" name="tanggal_pelaksanaan" class="form-control" value="{{ $pelaksanaan->tanggal_pelaksanaan->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Deskripsi Pelaksanaan</label>
                                                        <textarea name="deskripsi_pelaksanaan" class="form-control" rows="3" required>{{ $pelaksanaan->deskripsi_pelaksanaan }}</textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Status</label>
                                                        <select name="status" class="form-control" required>
                                                            <option value="terjadwal" {{ $pelaksanaan->status == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                                                            <option value="proses" {{ $pelaksanaan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                                            <option value="tuntas" {{ $pelaksanaan->status == 'tuntas' ? 'selected' : '' }}>Tuntas</option>
                                                            <option value="dijadwal_ulang" {{ $pelaksanaan->status == 'dijadwal_ulang' ? 'selected' : '' }}>Dijadwal Ulang</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Catatan</label>
                                                        <textarea name="catatan" class="form-control" rows="2">{{ $pelaksanaan->catatan }}</textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Bukti Pelaksanaan (Foto)</label>
                                                        <input type="file" name="bukti_pelaksanaan" class="form-control-file" accept="image/*">
                                                        @if($pelaksanaan->bukti_pelaksanaan)
                                                            <small class="text-muted">File saat ini: {{ $pelaksanaan->bukti_pelaksanaan }}</small>
                                                        @endif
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
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada pelaksanaan sanksi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Pelaksanaan -->
<div class="modal fade" id="tambahPelaksanaanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/bk/sanksi/{{ $sanksi->sanksi_id }}/pelaksanaan" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pelaksanaan Sanksi</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal_pelaksanaan" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Pelaksanaan</label>
                        <textarea name="deskripsi_pelaksanaan" class="form-control" rows="3" required placeholder="Jelaskan kegiatan pelaksanaan sanksi..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="terjadwal">Terjadwal</option>
                            <option value="proses">Proses</option>
                            <option value="tuntas">Tuntas</option>
                            <option value="dijadwal_ulang">Dijadwal Ulang</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Bukti Pelaksanaan (Foto)</label>
                        <input type="file" name="bukti_pelaksanaan" class="form-control-file" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, JPEG. Max: 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
