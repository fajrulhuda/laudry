@extends('layouts.app')

@section('title', 'Maxx Laundry | Detail')

@section('content')
<style>
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh; 
    }
    .card {
        width: 100%; 
        max-width: 400px; 
        margin: 0px auto;
    }
    h1 {
        text-align: center;
    }
</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mt-3 text-center">Daftar Pelanggan</h1>

            <div class="card mt-5">
                <div class="card-body">
                    <h5 class="card-title">Nama: {{ $customer->nama }}</h5>
                    <hr>
                    <h5 class="card-title">No Hp: {{ $customer->noHp }}</h5>
                    <hr>
                    <h5 class="card-title">Alamat: {{ $customer->alamat }}</h5>
                    <hr>
                    <h5 class="card-title">Berat Cucian: {{ $customer->berat }} Kg</h5>
                    <hr>
                    <h5 class="card-title">Harga: Rp.{{ number_format($customer->harga) }}</h5>
                    <hr>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
