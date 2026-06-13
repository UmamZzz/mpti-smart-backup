@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Judul Halaman -->
    <h1 class="h3 mb-4 text-gray-800">
        Pesanan Masuk
    </h1>

    <!-- Card -->
    <div class="card shadow mb-4">

        <!-- Header Card -->
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Daftar Pesanan
            </h6>
        </div>

        <div class="card-body">

            <!-- Tab Status -->
            <ul class="nav nav-tabs mb-4">

                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        Semua
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Pending
                        <span class="badge badge-danger ml-1">
                            3
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Diproses
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Dikirim
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Selesai
                    </a>
                </li>

            </ul>

            <!-- Tabel Pesanan -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light text-center">
                        <tr>
                            <th width="60">No</th>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th width="80">Qty</th>
                            <th>Total</th>
                            <th width="120">Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="text-center">1</td>
                            <td>INV-20260610-001</td>
                            <td>Andi Setiawan</td>
                            <td>Mouse Gaming RGB</td>
                            <td class="text-center">2</td>
                            <td>Rp100.000</td>
                            <td class="text-center">
                                <span class="badge badge-warning">
                                    Pending
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cogs"></i>
                                    Proses
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">2</td>
                            <td>INV-20260610-002</td>
                            <td>Budi Santoso</td>
                            <td>Keyboard Mechanical</td>
                            <td class="text-center">1</td>
                            <td>Rp150.000</td>
                            <td class="text-center">
                                <span class="badge badge-warning">
                                    Pending
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cogs"></i>
                                    Proses
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">3</td>
                            <td>INV-20260609-003</td>
                            <td>Citra Lestari</td>
                            <td>Headset Gaming</td>
                            <td class="text-center">1</td>
                            <td>Rp200.000</td>
                            <td class="text-center">
                                <span class="badge badge-warning">
                                    Pending
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cogs"></i>
                                    Proses
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
@endsection