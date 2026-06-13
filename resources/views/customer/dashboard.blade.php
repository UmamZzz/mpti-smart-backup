@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Dashboard S-Mart</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <h3>Selamat Datang, {{ Auth::user()->name }}</h3>
            <p>Anda berhasil login ke Sistem S-Mart.</p>
            
            <hr>
            
            <a href="{{ route('customer.produk.index') }}" class="btn btn-primary">
                <i class="fas fa-box"></i> PRODUK
            </a>
        </div>
    </div>
@endsection