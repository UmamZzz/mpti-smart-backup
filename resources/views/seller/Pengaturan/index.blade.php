@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Pengaturan Akun
    </h1>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">

        <!-- UBAH PASSWORD -->
        <div class="col-md-6 mb-4">

            <div class="card shadow">

                <div class="card-header">
                    <h5 class="mb-0">
                        Ubah Password
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('seller.password.update') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Password Lama</label>
                            <input
                                type="password"
                                name="password_lama"
                                class="form-control"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru</label>
                            <input
                                type="password"
                                name="password_baru"
                                class="form-control"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input
                                type="password"
                                name="password_baru_confirmation"
                                class="form-control"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Password
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- UBAH EMAIL -->
        <div class="col-md-6 mb-4">

            <div class="card shadow">

                <div class="card-header">
                    <h5 class="mb-0">
                        Ubah Email
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('seller.email.update') }}" method="POST">
                        @csrf

                        <div class="form-group">

                            <label>Email Saat Ini</label>

                            <input
                                type="email"
                                class="form-control"
                                value="{{ Auth::user()->email }}"
                                readonly>

                        </div>

                        <div class="form-group">

                            <label>Email Baru</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Ubah Email
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- NOTIFIKASI -->
    <div class="card shadow mb-4">

        <div class="card-header">
            <h5 class="mb-0">
                Pengaturan Notifikasi
            </h5>
        </div>

        <div class="card-body">

            <div class="custom-control custom-switch">

                <input
                    type="checkbox"
                    class="custom-control-input"
                    id="notifPesanan"
                    checked>

                <label
                    class="custom-control-label"
                    for="notifPesanan">

                    Notifikasi Pesanan Baru

                </label>

            </div>

            <br>

            <div class="custom-control custom-switch">

                <input
                    type="checkbox"
                    class="custom-control-input"
                    id="notifUlasan"
                    checked>

                <label
                    class="custom-control-label"
                    for="notifUlasan">

                    Notifikasi Ulasan Pelanggan

                </label>

            </div>

        </div>

    </div>

    <!-- REKENING -->
    <div class="card shadow mb-4">

        <div class="card-header">
            <h5 class="mb-0">
                Rekening Bank / E-Wallet
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('seller.rekening.update') }}"
      method="POST">

    @csrf

    <div class="row">

        <div class="col-md-4">

            <label>Nama Bank</label>

            <input type="text"
                   name="nama_bank"
                   class="form-control"
                   value="{{ $user->nama_bank }}">

        </div>

        <div class="col-md-4">

            <label>No Rekening</label>

            <input type="text"
                   name="nomor_rekening"
                   class="form-control"
                   value="{{ $user->nomor_rekening }}">

        </div>

        <div class="col-md-4">

            <label>Atas Nama</label>

            <input type="text"
                   name="atas_nama"
                   class="form-control"
                   value="{{ $user->atas_nama }}">

        </div>

    </div>

    <br>

    <button type="submit"
            class="btn btn-success">
        Simpan Rekening
    </button>

</form>

@if($user->nama_bank)

<div class="alert alert-info mt-3">

    <h5>Data Rekening Saat Ini</h5>

    <table class="table table-bordered mt-2">

        <tr>
            <th>Bank / E-Wallet</th>
            <td>{{ $user->nama_bank }}</td>
        </tr>

        <tr>
            <th>Nomor Rekening</th>
            <td>{{ $user->nomor_rekening }}</td>
        </tr>

        <tr>
            <th>Atas Nama</th>
            <td>{{ $user->atas_nama }}</td>
        </tr>

    </table>

</div>

@endif

        </div>

    </div>

    <!-- KEAMANAN -->
    <div class="card shadow">

        <div class="card-header">
            <h5 class="mb-0">
                Keamanan Akun
            </h5>
        </div>

        <div class="card-body">

            <p>
                Status Verifikasi Email :

                @if(Auth::user()->email_verified_at)
                    <span class="badge badge-success">
                        Terverifikasi
                    </span>
                @else
                    <span class="badge badge-danger">
                        Belum Verifikasi
                    </span>
                @endif

            </p>

            <p>
                Login Terakhir :
                {{ now()->format('d M Y H:i') }}
            </p>

            <form
                action="{{ route('seller.logout.all') }}"
                method="POST">

                @csrf

                <div class="form-group">

                    <label>
                        Masukkan Password untuk Konfirmasi
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>

                </div>

                <button
                    type="submit"
                    class="btn btn-danger">

                    Keluar dari Semua Perangkat
                    

                </button>

            </form>

        </div>

    </div>

</div>

@endsection