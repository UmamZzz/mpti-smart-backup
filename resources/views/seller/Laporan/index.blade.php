@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4">
        Laporan Penjualan
    </h1>

    <div class="card shadow">

        <div class="card-body">
            

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pesanan</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($laporan as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td>Rp {{ number_format($item->total_price) }}</td>
                        <td>{{ $item->status }}</td>
                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection