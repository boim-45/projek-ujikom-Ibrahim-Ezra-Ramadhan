@extends('kesiswaan.layout.kesiswaanmain')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">History Semua Siswa</h1>
    </div>
    
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pelanggaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pelanggarans->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Prestasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $prestasis->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Poin Pelanggaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pelanggarans->sum('poin') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-minus-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Poin Prestasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $prestasis->sum('poin') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-plus-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Data</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label for="startDate">Tanggal Mulai:</label>
                    <input type="date" id="startDate" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="endDate">Tanggal Akhir:</label>
                    <input type="date" id="endDate" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="kelasFilter">Kelas:</label>
                    <select id="kelasFilter" class="form-control">
                        <option value="">Semua Kelas</option>
                        @foreach($pelanggarans->pluck('siswa.kelas.nama_kelas')->merge($prestasis->pluck('siswa.kelas.nama_kelas'))->unique()->filter() as $kelas)
                            <option value="{{ $kelas }}">{{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" id="resetFilter" class="btn btn-secondary mr-2">Reset</button>
                    <button type="button" id="exportData" class="btn btn-success">Export Excel</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="historyTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="pelanggaran-tab" data-toggle="tab" href="#pelanggaran" role="tab">
                <i class="fas fa-exclamation-triangle text-danger"></i> Pelanggaran
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="prestasi-tab" data-toggle="tab" href="#prestasi" role="tab">
                <i class="fas fa-trophy text-warning"></i> Prestasi
            </a>
        </li>
    </ul>

    <!-- Tab content -->
    <div class="tab-content" id="historyTabsContent">
        <!-- Pelanggaran Tab -->
        <div class="tab-pane fade show active" id="pelanggaran" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">History Pelanggaran Semua Siswa</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="pelanggaranTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jenis Pelanggaran</th>
                                    <th>Poin</th>
                                    <th>Guru Pencatat</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pelanggarans as $index => $pelanggaran)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pelanggaran->tanggal->format('d/m/Y') }}</td>
                                    <td>{{ $pelanggaran->siswa->nama_siswa }}</td>
                                    <td>{{ $pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $pelanggaran->jenisPelanggaran->nama_pelanggaran }}</td>
                                    <td>
                                        <span class="badge badge-danger">{{ $pelanggaran->poin }}</span>
                                    </td>
                                    <td>{{ $pelanggaran->guruPencatat->nama_guru ?? '-' }}</td>
                                    <td>{{ $pelanggaran->keterangan ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data pelanggaran</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prestasi Tab -->
        <div class="tab-pane fade" id="prestasi" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">History Prestasi Semua Siswa</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="prestasiTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jenis Prestasi</th>
                                    <th>Tingkat</th>
                                    <th>Poin</th>
                                    <th>Guru Pencatat</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($prestasis as $index => $prestasi)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $prestasi->tanggal->format('d/m/Y') }}</td>
                                    <td>{{ $prestasi->siswa->nama_siswa }}</td>
                                    <td>{{ $prestasi->siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $prestasi->jenisPrestasi->nama_prestasi }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ ucfirst($prestasi->tingkat) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">{{ $prestasi->poin }}</span>
                                    </td>
                                    <td>{{ $prestasi->guruPencatat->nama_guru ?? '-' }}</td>
                                    <td>{{ $prestasi->keterangan ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data prestasi</td>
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

@push('scripts')
<script>
$(document).ready(function() {
    // DataTable configuration for Pelanggaran
    var pelanggaranTable = $('#pelanggaranTable').DataTable({
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            },
            "emptyTable": "Tidak ada data yang tersedia",
            "zeroRecords": "Tidak ditemukan data yang sesuai"
        },
        "order": [[ 1, "desc" ]],
        "pageLength": 25,
        "responsive": true,
        "columnDefs": [
            { "orderable": false, "targets": [0] }
        ]
    });
    
    // DataTable configuration for Prestasi
    var prestasiTable = $('#prestasiTable').DataTable({
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            },
            "emptyTable": "Tidak ada data yang tersedia",
            "zeroRecords": "Tidak ditemukan data yang sesuai"
        },
        "order": [[ 1, "desc" ]],
        "pageLength": 25,
        "responsive": true,
        "columnDefs": [
            { "orderable": false, "targets": [0] }
        ]
    });
    
    // Custom date range filtering
    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex) {
            var startDate = $('#startDate').val();
            var endDate = $('#endDate').val();
            var kelasFilter = $('#kelasFilter').val();
            
            if (!startDate && !endDate && !kelasFilter) {
                return true;
            }
            
            var dateCol = data[1]; // Tanggal column
            var kelasCol = data[3]; // Kelas column
            
            // Convert date format from dd/mm/yyyy to yyyy-mm-dd for comparison
            var dateParts = dateCol.split('/');
            var rowDate = dateParts[2] + '-' + dateParts[1].padStart(2, '0') + '-' + dateParts[0].padStart(2, '0');
            
            var dateMatch = true;
            if (startDate && endDate) {
                dateMatch = (rowDate >= startDate && rowDate <= endDate);
            } else if (startDate) {
                dateMatch = (rowDate >= startDate);
            } else if (endDate) {
                dateMatch = (rowDate <= endDate);
            }
            
            var kelasMatch = true;
            if (kelasFilter) {
                kelasMatch = (kelasCol === kelasFilter);
            }
            
            return dateMatch && kelasMatch;
        }
    );
    
    // Filter event handlers
    $('#startDate, #endDate, #kelasFilter').on('change', function() {
        pelanggaranTable.draw();
        prestasiTable.draw();
    });
    
    // Reset filter
    $('#resetFilter').on('click', function() {
        $('#startDate, #endDate').val('');
        $('#kelasFilter').val('');
        pelanggaranTable.draw();
        prestasiTable.draw();
    });
    
    // Export functionality (placeholder)
    $('#exportData').on('click', function() {
        alert('Fitur export akan segera tersedia!');
    });
});
</script>
@endpush
@endsection