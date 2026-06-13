@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Dashboard Toko: {{ auth()->user()->name }}
        </h1>
    </div>

    <!-- Statistik Dashboard -->
    <div class="row">

        <!-- Produk Saya -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Produk Saya
                            </div>

                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalProduk ?? 0 }}
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Pesanan Masuk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Pesanan Masuk
                            </div>

                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ count($recentOrders ?? []) }}
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Pendapatan
                            </div>

                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($recentOrders->sum('total_price') ?? 0, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Produk Hampir Habis -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Produk Hampir Habis
                            </div>

                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $produkHampirHabis ?? 0 }}
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Rating Toko -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Rating Toko
                            </div>

                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                ⭐ {{ $ratingToko ?? 5.0 }}/5
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel Pesanan dan Stok -->
    <div class="row">

        <!-- Pesanan -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Pesanan Masuk ke Toko Saya
                    </h6>
                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentOrders ?? [] as $order)

                                <tr>
                                    <td>{{ $order->user->name ?? 'User Tidak Dikenal' }}</td>

                                    <td>
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="badge badge-info">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Belum ada pesanan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>
        </div>

        <!-- Stok Produk -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Stok Produk Saya
                    </h6>
                </div>

                <div class="card-body">

                    <ul class="list-group list-group-flush">

                        @forelse($allProducts ?? [] as $product)

                            <li class="list-group-item d-flex justify-content-between align-items-center">

                                {{ $product->nama_produk }}

                                @if($product->stok <= 5)

                                    <span class="badge badge-danger badge-pill">
                                        {{ $product->stok }}
                                    </span>

                                @else

                                    <span class="badge badge-success badge-pill">
                                        {{ $product->stok }}
                                    </span>

                                @endif

                            </li>

                        @empty

                            <li class="list-group-item text-center text-muted">
                                Belum ada produk.
                            </li>

                        @endforelse

                    </ul>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection