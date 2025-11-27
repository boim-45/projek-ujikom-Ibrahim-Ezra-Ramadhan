@extends('admin.layout.adminmain')
@section('content')
                    <div class="container-fluid">
                        <div class=" mb-4">
                        <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <div class="row g-4">
                                <div class="col-md-6">
                            <h6 class="m-0 font-weight-bold text-primary">Monitoring</h6>
                            </div>
                                    </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table w-100" id="dataTable" width="100%" cellspacing="0" >
                                    <thead>
                                        <tr>
                                    <th>No</th>
                                    <th>Pelanggaran</th>
                                    <th>Catatan</th>
                                    <th>Status</th>
                                    <th>opsi</th>
                                </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                    <td>1</td>
                                    <td>Berkata Kasar</td>
                                    <td>Berkata kasar saat berbicara dengan teman</td>
                                    <td>ringan</td>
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