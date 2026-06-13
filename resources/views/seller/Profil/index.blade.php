@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Profil Toko
    </h1>

    <div class="card shadow">

        <div class="card-body">

            <div class="form-group">
                <label>Nama Toko</label>
                <input type="text"
                       class="form-control"
                       value="PUTRA STORE">
            </div>

            <div class="form-group">
                <label>Logo Toko</label>

                <input type="file"
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Deskripsi Toko</label>

                <textarea class="form-control" rows="4">
Menjual kebutuhan elektronik...
                </textarea>
            </div>

            <div class="form-group">
                <label>Alamat</label>

                <input type="text"
                       class="form-control"
                       value="Jakarta">
            </div>

            <div class="form-group">
                <label>No WhatsApp</label>

                <input type="text"
                       class="form-control"
                       value="08123456789">
            </div>

            <div class="form-group">
                <label>Email Toko</label>

                <input type="email"
                       class="form-control"
                       value="putrastore@gmail.com">
            </div>

            <button class="btn btn-primary">
                Simpan Profil
            </button>

        </div>

    </div>

</div>
@endsection