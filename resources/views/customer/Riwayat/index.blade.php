@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Riwayat Pembelian
    </h1>

    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Data Pembelian Saya
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light text-center">

                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Invoice</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($riwayat as $item)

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
                                Rp{{ number_format($item->total_price,0,',','.') }}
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

                                @else

                                    <span class="badge badge-warning">
                                        Menunggu
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada riwayat pembelian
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