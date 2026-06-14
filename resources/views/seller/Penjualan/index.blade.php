@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Judul Halaman -->
    <h1 class="h3 mb-4 text-gray-800">
        Riwayat Penjualan
    </h1>

    <!-- Card -->
    <div class="card shadow mb-4">

        <!-- Header -->
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Data Riwayat Penjualan
            </h6>
        </div>

        <!-- Body -->
        <div class="card-body">

            <!-- Form Filter -->
            <form method="GET" action="{{ route('seller.penjualan') }}">

                <div class="row mb-4">

                    <div class="col-md-4">
                        <label>Dari Tanggal</label>

                        <input
                            type="date"
                            name="dari"
                            class="form-control"
                            value="{{ $dari ?? '' }}">
                    </div>

                    <div class="col-md-4">
                        <label>Sampai Tanggal</label>

                        <input
                            type="date"
                            name="sampai"
                            class="form-control"
                            value="{{ $sampai ?? '' }}">
                    </div>

                    <div class="col-md-4 d-flex align-items-end">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="fas fa-search"></i>
                            Filter

                        </button>

                        <a
                            href="{{ route('seller.penjualan') }}"
                            class="btn btn-secondary ml-2">

                            Reset

                        </a>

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

                        @forelse($penjualan as $item)

                            <tr>

                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $item->invoice ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->customer_name ?? '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->total_price, 0, ',', '.') }}
                                </td>

                                <td class="text-center">

                                    @if($item->status == 'selesai')

                                        <span class="badge badge-success">
                                            Selesai
                                        </span>

                                    @elseif($item->status == 'dikirim')

                                        <span class="badge badge-info">
                                            Dikirim
                                        </span>

                                    @elseif($item->status == 'diproses')

                                        <span class="badge badge-primary">
                                            Diproses
                                        </span>

                                    @elseif($item->status == 'menunggu')

                                        <span class="badge badge-warning">
                                            Menunggu
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            {{ ucfirst($item->status) }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center text-muted py-4">

                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>

                                    Belum ada data penjualan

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