@extends('kesiswaan.layout.kesiswaanmain')
@section('content')
                    <div class="container-fluid">
                        <div class=" mb-4">
                        <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <div class="row g-4">
                                <div class="col-md-6">
                            <h6 class="m-0 font-weight-bold text-primary">Siswa</h6>
                            </div>
                            <div class="col-md-6" style="text-align: right;">
                            <a href="#" class="btn btn-primary btn-icon-split">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-plus-circle"></i>
                                        </span>
                                        <span class="text">Tambah Data Siswa</span>
                                    </a>
                                    </div>
                                    </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table w-100" id="dataTable" width="100%" cellspacing="0" >
                                    <thead>
                                        <tr>
                                    <th>No</th>
                                    <th>Nis</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
                                    <th>opsi</th>
                                </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                    <td>1</td>
                                    <td>08756756976</td>
                                    <td>Ibrahim</td>
                                    <td>XII</td>
                                    <td>Laki-laki</td>
                                    <td><a href="#" class="btn btn-success btn-icon-split">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-check"></i>
                                        </span>
                                        <span class="text">Edit</span>
                                    </a>
                                <a href="#" class="btn btn-danger btn-icon-split">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-trash"></i>
                                        </span>
                                        <span class="text">Delete</span>
                                    </a></td>
                                </tr>
                                
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    </div>
</div>
@endsection