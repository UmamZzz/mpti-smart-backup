@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Customer</h1>
        <span class="text-muted">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>! 👋</span>
    </div>

    <div class="row">

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Keranjang Belanja</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ count(session('cart', [])) }} Produk
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-2 mb-0 text-muted text-xs">
                        <a href="{{ route('customer.keranjang') }}" class="text-primary">Lihat detail <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pesanan Saya</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Pantau Transaksi</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-2 mb-0 text-muted text-xs">
                        <a href="{{ route('customer.pesanan') }}" class="text-warning">Cek status pengiriman <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Ulasan Saya</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Beri Feedback</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-2 mb-0 text-muted text-xs">
                        <a href="{{ route('customer.ulasan') }}" class="text-success">Tulis review baru <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4 bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="font-weight-bold">Belanja Hemat, Cepat & Aman! 🛒</h4>
                            <p class="mb-0 opacity-75">Temukan berbagai macam produk unggulan langsung dari penjual terpercaya. Jangan ragu untuk memberikan ulasan terbaikmu setelah barang sampai!</p>
                        </div>
                        <div class="col-md-4 text-right d-none d-md-block">
                            <a href="{{ route('customer.produk.index') }}" class="btn btn-light btn-md font-weight-bold text-primary shadow-sm px-4">
                                Mulai Belanja Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection