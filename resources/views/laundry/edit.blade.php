@extends('layouts.app')

@section('title', 'Maxx Laundry | Edit Data')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h1 class="mt-3">Edit Data Pelanggan</h1>

            <form role="form" action="/laundry/{{ $customer->id }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="form-group">
                    <label for="nama" class="form-control-label">Nama Pelanggan</label>
                    <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama Pelanggan" value="{{$customer->nama}}">
                </div>
                <div class="form-group">
                    <label for="noHp" class="form-control-label">No Hp</label>
                    <input type="text" class="form-control" name="noHp" id="noHp" placeholder="Masukkan No. Hp Pelanggan" value="{{$customer->noHp}}">
                </div>
                <div class="form-group">
                    <label for="Alamat" class="form-control-label">Alamat</label>
                    <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Masukkan Alamat Pelanggan" value="{{$customer->alamat}}">
                </div>
                <div class="form-group">
                    <label for="berat" class="form-control-label">Berat Cucian</label>
                    <input type="text" class="form-control" name="berat" id="berat" placeholder="Masukkan Berat Cucian" value="{{$customer->berat}}">
                </div>
                <div class="form-group">
                    <label for="harga" class="form-control-label">Harga</label>
                    <input type="text" class="form-control" name="harga" id="harga" placeholder="Masukkan Harga Cucian" value="{{$customer->harga}}">
                </div>
                <button class="btn btn-primary" type="submit">Edit Data</button>
            </form>
        </div>
    </div>
</div>
@endsection
