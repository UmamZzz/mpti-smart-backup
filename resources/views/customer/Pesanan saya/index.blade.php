@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tracking Pesanan Saya (EPIC 5)</h1>

    <div class="card shadow">
        <div class="card-body">
            @if(isset($orders) && $orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No. Order</th>
                                <th>Tanggal Transaksi</th>
                                <th>Total Bayar</th>
                                <th>Status Pengiriman</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>#ORD-{{ $order->id }}</td>
                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y H:i') }} WIB</td>
                                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge badge-warning p-2"><i class="fas fa-clock"></i> Pending (Menunggu Seller)</span>
                                        @elseif($order->status == 'diproses')
                                            <span class="badge badge-primary p-2"><i class="fas fa-box"></i> Sedang Diproses</span>
                                        @elseif($order->status == 'dikirim')
                                            <span class="badge badge-info p-2"><i class="fas fa-truck"></i> Sedang Dikirim</span>
                                        @elseif($order->status == 'selesai')
                                            <span class="badge badge-success p-2"><i class="fas fa-check-circle"></i> Selesai</span>
                                        @else
                                            <span class="badge badge-danger p-2">Dibatalkan</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-box-open fa-3x mb-3"></i>
                    <h5>Kamu belum memiliki riwayat pesanan apa pun.</h5>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection