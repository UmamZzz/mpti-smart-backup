@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Judul -->
    <h1 class="h3 mb-4 text-gray-800">
        Ulasan Pelanggan
    </h1>

    <!-- Card -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Data Ulasan Pelanggan
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light text-center">
                        <tr>
                            <th width="60">No</th>
                            <th>Customer</th>
                            <th>Produk</th>
                            <th width="120">Rating</th>
                            <th>Ulasan</th>
                            <th width="150">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($ulasan as $item)

                        <tr>

                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $item->produk->nama_produk ?? '-' }}
                            </td>

                            <td class="text-center">

                                @for($i = 1; $i <= $item->rating; $i++)
                                    ⭐
                                @endfor

                            </td>

                            <td>
                                {{ $item->komentar }}
                            </td>

                            <td>
                                {{ $item->created_at->format('d M Y') }}
                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6" class="text-center text-muted">

                                Belum ada ulasan pelanggan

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