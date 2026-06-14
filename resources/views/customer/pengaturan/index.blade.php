@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Pengaturan Akun
    </h1>

    <div class="card shadow">

        <div class="card-body">

            <form action="{{ route('customer.password.update') }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label>Password Lama</label>

                    <input
                        type="password"
                        name="password_lama"
                        class="form-control">

                </div>

                <div class="form-group">

                    <label>Password Baru</label>

                    <input
                        type="password"
                        name="password_baru"
                        class="form-control">

                </div>

                <div class="form-group">

                    <label>Konfirmasi Password</label>

                    <input
                        type="password"
                        name="password_baru_confirmation"
                        class="form-control">

                </div>

                <button
                    type="submit"
                    class="btn btn-primary">

                    Simpan Perubahan

                </button>

            </form>

        </div>

    </div>

</div>

@endsection