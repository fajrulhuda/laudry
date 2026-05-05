@extends('layouts.app')

@section('title', 'Maxx Laundry | Tambah Data')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h1 class="mt-3">Tambah Data Pelanggan</h1>

            <form role="form" action="/laundry" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="nama" class="form-control-label">Nama Pelanggan</label>
                    <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama Pelanggan" >
                </div>
                <div class="form-group">
                    <label for="noHp" class="form-control-label">No Hp</label>
                    <input type="text" class="form-control" name="noHp" id="noHp" placeholder="Masukkan No. Hp Pelanggan" required>
                </div>
                <div class="form-group">
                    <label for="Alamat" class="form-control-label">Alamat</label>
                    <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Masukkan Alamat Pelanggan" required>
                </div>
                <div class="form-group">
                    <label for="berat" class="form-control-label">Berat Cucian</label>
                    <input type="text" class="form-control" name="berat" id="berat" placeholder="Masukkan Berat Cucian" required>
                </div>
                <div class="form-group">
                    <label for="harga" class="form-control-label">Harga</label>
                    <input type="text" class="form-control" name="harga" id="harga" placeholder="Masukkan Harga Cucian" required>
                </div>
                <button class="btn btn-primary" type="submit">Simpan Data</button>
            </form>
        </div>
    </div>
</div>
@endsection
