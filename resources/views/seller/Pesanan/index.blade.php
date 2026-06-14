@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Pesanan Masuk
    </h1>

    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Daftar Pesanan
            </h6>
        </div>

        <div class="card-body">

            {{-- Filter Status --}}
           <ul class="nav nav-tabs mb-4">

    <li class="nav-item">
        <a href="{{ route('seller.pesanan') }}"
           class="nav-link {{ empty($status ?? '') ? 'active' : '' }}">
            Semua
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('seller.pesanan',['status'=>'menunggu']) }}"
           class="nav-link {{ ($status ?? '') == 'menunggu' ? 'active' : '' }}">
            Pending
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('seller.pesanan',['status'=>'diproses']) }}"
           class="nav-link {{ ($status ?? '') == 'diproses' ? 'active' : '' }}">
            Diproses
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('seller.pesanan',['status'=>'dikirim']) }}"
           class="nav-link {{ ($status ?? '') == 'dikirim' ? 'active' : '' }}">
            Dikirim
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('seller.pesanan',['status'=>'selesai']) }}"
           class="nav-link {{ ($status ?? '') == 'selesai' ? 'active' : '' }}">
            Selesai
        </a>
    </li>

</ul>

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light text-center">

                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($pesanan as $item)

                        <tr>

                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->invoice }}
                            </td>

                            <td>
                                {{ $item->customer_name }}
                            </td>

                            <td>
                                {{ $item->product_name }}
                            </td>

                            <td class="text-center">
                                {{ $item->qty }}
                            </td>

                            <td>
                                Rp {{ number_format($item->total_price,0,',','.') }}
                            </td>

                            <td class="text-center">

                                @if($item->status == 'menunggu')

                                    <span class="badge badge-warning">
                                        Pending
                                    </span>

                                @elseif($item->status == 'diproses')

                                    <span class="badge badge-info">
                                        Diproses
                                    </span>

                                @elseif($item->status == 'dikirim')

                                    <span class="badge badge-primary">
                                        Dikirim
                                    </span>

                                @elseif($item->status == 'selesai')

                                    <span class="badge badge-success">
                                        Selesai
                                    </span>

                                @endif

                            </td>

                            <td class="text-center">

                                @if($item->status == 'menunggu')

                                    <form action="{{ route('pesanan.updateStatus',$item->id) }}"
                                          method="POST">

                                        @csrf

                                        <input type="hidden"
                                               name="status"
                                               value="diproses">

                                        <button class="btn btn-primary btn-sm">
                                            Proses
                                        </button>

                                    </form>

                                @elseif($item->status == 'diproses')

                                    <form action="{{ route('pesanan.updateStatus',$item->id) }}"
                                          method="POST">

                                        @csrf

                                        <input type="hidden"
                                               name="status"
                                               value="dikirim">

                                        <button class="btn btn-info btn-sm">
                                            Kirim
                                        </button>

                                    </form>

                                @elseif($item->status == 'dikirim')

                                    <form action="{{ route('pesanan.updateStatus',$item->id) }}"
                                          method="POST">

                                        @csrf

                                        <input type="hidden"
                                               name="status"
                                               value="selesai">

                                        <button class="btn btn-success btn-sm">
                                            Selesai
                                        </button>

                                    </form>

                                @else

                                    <span class="badge badge-success">
                                        Selesai
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                Tidak ada pesanan
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection