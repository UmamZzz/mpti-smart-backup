@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Admin S-MART</h1>
    </div>

    {{-- Statistik Row 1 --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Seller</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSeller }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Customer</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCustomer }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Produk</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProduk }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Revenue</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalRevenue) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pesanan & Stok --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pesanan Terbaru</h6>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead><tr><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>{{ $order->user->name ?? 'Guest' }}</td>
                                <td>Rp {{ number_format($order->total_price) }}</td>
                                <td><span class="badge badge-info">{{ $order->status }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Semua Produk</h6></div>
                <div class="card-body">
                    @foreach($allProducts as $p)
                    <div class="mb-3">
                        <small>{{ $p->nama_produk }}</small>
                        <div class="progress"><div class="progress-bar" style="width: {{ min($p->stok, 100) }}%">{{ $p->stok }}</div></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection