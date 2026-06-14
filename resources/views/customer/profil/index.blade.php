@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Profil Saya
    </h1>

    <div class="card shadow">

        <div class="card-body">

            <table class="table">

                <tr>
                    <th width="200">Nama</th>
                    <td>{{ $user->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>

                <tr>
                    <th>Role</th>
                    <td>{{ ucfirst($user->role) }}</td>
                </tr>

                <tr>
                    <th>Tanggal Bergabung</th>
                    <td>
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                </tr>

            </table>

        </div>

    </div>

</div>

@endsection