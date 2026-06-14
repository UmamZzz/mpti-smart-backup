@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Ulasan Saya</h1>
        <button type="button" class="btn btn-primary shadow-sm" data-toggle="modal" data-target="#modalTulisUlasan">
            <i class="fas fa-edit fa-sm text-white-50"></i> Tulis Ulasan Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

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

                            <td class="text-warning">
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

<div class="modal fade" id="modalTulisUlasan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Beri Ulasan Produk</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('customer.ulasan.simpan') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="rating">Rating Bintang (1 - 5)</label>
                        <select name="rating" id="rating" class="form-control" required>
                            <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                            <option value="4">⭐⭐⭐⭐ (4 - Puas)</option>
                            <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                            <option value="2">⭐⭐ (2 - Kurang Puas)</option>
                            <option value="1">⭐ (1 - Kecewa)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="komentar">Komentar / Review</label>
                        <textarea name="komentar" id="komentar" rows="4" class="form-control" placeholder="Tulis pengalaman belanjamu di sini..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection