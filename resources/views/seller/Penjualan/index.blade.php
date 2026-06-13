@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Judul Halaman -->
    <h1 class="h3 mb-4 text-gray-800">
        Riwayat Penjualan
    </h1>

    <!-- Card Filter & Tabel -->
    <div class="card shadow mb-4">

        <!-- Header Card -->
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Data Riwayat Penjualan
            </h6>
        </div>

        <div class="card-body">

            <!-- Form Filter -->
            <form action="" method="GET">
                <div class="row mb-4">

                    <div class="col-md-5">
                        <label class="font-weight-bold">
                            Dari Tanggal
                        </label>
                        <input
                            type="date"
                            name="tanggal_awal"
                            class="form-control">
                    </div>

                    <div class="col-md-5">
                        <label class="font-weight-bold">
                            Sampai Tanggal
                        </label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i>
                            Filter
                        </button>
                    </div>

                </div>
            </form>

            <!-- Tabel -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light text-center">
                        <tr>
                            <th width="60">No</th>
                            <th>Tanggal</th>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="text-center">1</td>
                            <td>10 Juni 2026</td>
                            <td>INV-20260610-001</td>
                            <td>Andi Setiawan</td>
                            <td>Rp100.000</td>
                            <td class="text-center">
                                <span class="badge badge-success">
                                    Selesai
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">2</td>
                            <td>10 Juni 2026</td>
                            <td>INV-20260610-002</td>
                            <td>Budi Santoso</td>
                            <td>Rp150.000</td>
                            <td class="text-center">
                                <span class="badge badge-success">
                                    Selesai
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">3</td>
                            <td>9 Juni 2026</td>
                            <td>INV-20260609-003</td>
                            <td>Citra Lestari</td>
                            <td>Rp200.000</td>
                            <td class="text-center">
                                <span class="badge badge-success">
                                    Selesai
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">4</td>
                            <td>8 Juni 2026</td>
                            <td>INV-20260608-004</td>
                            <td>Deni Saputra</td>
                            <td>Rp300.000</td>
                            <td class="text-center">
                                <span class="badge badge-success">
                                    Selesai
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
@endsection