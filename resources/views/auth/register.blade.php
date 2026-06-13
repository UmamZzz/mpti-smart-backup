@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-xl-5 col-lg-6 col-md-8">
        <div class="card o-hidden border-0 shadow-lg my-5" style="border-radius: 20px !important;">
            <div class="card-body p-0">
                <div class="p-5">
                    <div class="text-center mb-4">
                        <div class="sidebar-brand-text" style="font-size: 2rem; font-weight: 800; color: #4e73df; letter-spacing: 0.05rem;">
                            S-MART
                        </div>
                    </div>

                    <form class="user" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="form-group">
                            <input type="text" name="name" class="form-control form-control-user @error('name') is-invalid @enderror" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                            @error('name')<span class="text-danger small ml-3">{{ $message }}</span>@enderror
                        </div>
                        
                        <div class="form-group">
                            <input type="email" name="email" class="form-control form-control-user @error('email') is-invalid @enderror" placeholder="Alamat Email" value="{{ old('email') }}" required>
                            @error('email')<span class="text-danger small ml-3">{{ $message }}</span>@enderror
                        </div>
                        
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <input type="password" name="password" class="form-control form-control-user @error('password') is-invalid @enderror" placeholder="Password" required>
                            </div>
                            <div class="col-sm-6">
                                <input type="password" name="password_confirmation" class="form-control form-control-user" placeholder="Konfirmasi Password" required>
                            </div>
                            <div class="col-12 mt-1">
                                @error('password')<span class="text-danger small ml-3">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="form-group">
    <select name="role" class="form-control" style="border-radius: 10rem; padding: 0.5rem 1rem; height: 3rem;" required>
        <option value="" disabled selected>Daftar sebagai...</option>
        <option value="customer">Customer</option>
        <option value="seller">Seller</option>
    </select>
    @error('role')<span class="text-danger small ml-3">{{ $message }}</span>@enderror
</div>
                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Buat Akun
                        </button>
                    </form>
                    <hr>
                    <div class="text-center">
                        <a class="small" href="{{ route('login') }}">Sudah punya akun? Login di sini!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection