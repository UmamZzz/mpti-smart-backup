@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Ulasan Pelanggan
    </h1>

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Customer</th>
                            <th>Produk</th>
                            <th>Rating</th>
                            <th>Ulasan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>Budi</td>
                            <td>Mouse Gaming RGB</td>
                            <td>⭐⭐⭐⭐⭐</td>
                            <td>Barang bagus</td>
                            <td>10 Juni 2026</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Ani</td>
                            <td>Keyboard Mechanical</td>
                            <td>⭐⭐⭐⭐</td>
                            <td>Pengiriman cepat</td>
                            <td>9 Juni 2026</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
@endsection