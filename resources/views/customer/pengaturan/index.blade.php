@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Pengaturan Akun</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Profil Saya</h6>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Nama Lengkap</label>
                        <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Alamat Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Role Akun</label>
                        <input type="text" class="form-control text-uppercase" value="{{ $user->role }}" readonly>
                    </div>
                    <small class="text-muted">*Data di atas sesuai dengan akun registrasi utama Anda.</small>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection