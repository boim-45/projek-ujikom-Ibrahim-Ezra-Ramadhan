@extends('auth.layout.main')
@section('content')
<div class="row">
    <div class="col-lg-6 d-none d-lg-block">
        <div class="d-flex align-items-center justify-content-center h-100">
            <img src="{{ asset('asset_admin/img/bbn.jpeg') }}" alt="Logo SMK Bakti Nusantara 666" class="img-fluid" style="max-width: 80%;">
        </div>
    </div>
    <div class="col-lg-6">
        <div class="p-5">
            <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Sistem Pelanggaran SMK Bakti Nusantara 666</h1>
            </div>
            
            @if($errors->has('login'))
                <div class="alert alert-danger">
                    {{ $errors->first('login') }}
                </div>
            @endif
            
            <form class="user" method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <input type="text" name="username" class="form-control form-control-user" 
                           placeholder="Username" value="{{ old('username') }}" required>
                    @error('username')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control form-control-user"
                           placeholder="Password" required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-user btn-block">
                    Login
                </button>
            </form>
            
            <hr>
            <div class="text-center">
                <small class="text-muted">
                    Login akan mengarahkan Anda ke halaman sesuai role/level akun
                </small>
            </div>
        </div>
    </div>
</div>
@endsection