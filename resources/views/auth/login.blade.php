@extends('layouts.app')

@section('content')
<!-- Tambahkan style agar pojok membulat dan font tidak terlalu berat -->
<style>
    .card-rounded {
        border-radius: 20px !important;
        overflow: hidden;
    }
    .custom-title {
        font-weight: 600 !important; /* Membuat font sedikit lebih ringan dari bold biasa */
        color: #4e73df; /* Warna biru khas template */
    }
</style>

<div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-xl-5 col-lg-6 col-md-8">
        <!-- Gunakan class custom card-rounded -->
        <div class="card o-hidden border-0 shadow-lg my-5 card-rounded">
            <div class="card-body p-0">
                <div class="p-5">
<div class="text-center mb-4">
    <div class="sidebar-brand-text" style="font-size: 2rem; font-weight: 800; color: #4e73df; letter-spacing: 0.05rem;">
        S-MART
    </div>
</div>
                    <form class="user" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group">
                            <input type="email" name="email" class="form-control form-control-user" placeholder="Masukkan Email..." required>
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Login
                        </button>
                    </form>
                    <hr>
                    <div class="text-center">
                        <a class="small" href="{{ route('register') }}">Belum punya akun? Daftar sekarang!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection