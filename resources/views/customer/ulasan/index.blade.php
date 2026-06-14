@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Ulasan Saya
    </h1>

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($ulasan as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @for($i=1;$i<=$item->rating;$i++)
                                    ⭐
                                @endfor
                            </td>

                            <td>{{ $item->komentar }}</td>

                            <td>
                                {{ $item->created_at->format('d M Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada ulasan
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