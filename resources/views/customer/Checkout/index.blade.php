@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Checkout</h1>

    <div class="card shadow">
        <div class="card-body">
            @if(count($cart) > 0)
                <h5>Ringkasan Pesanan</h5>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach($cart as $id => $details)
                                @php $subtotal = $details['price'] * $details['quantity']; @endphp
                                @php $total += $subtotal; @endphp
                                <tr>
                                    <td>{{ $details['name'] }}</td>
                                    <td>Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                    <td>{{ $details['quantity'] }}</td>
                                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="font-weight-bold bg-light">
                                <td colspan="3" class="text-right">Total yang Harus Dibayar:</td>
                                <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-right mt-4">
                   <form action="{{ route('customer.checkout.proses') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-success btn-lg">
        <i class="fas fa-check-circle"></i> Buat Pesanan Sekarang
    </button>
</form>
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                    <h5>Belum ada produk untuk checkout.</h5>
                    <p>Silakan pilih produk di katalog terlebih dahulu.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection