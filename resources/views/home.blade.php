@extends('layouts.app')

@section('title', 'Maxx Laundry | Dashboard')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-15">
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif
            <h1 class="mt-3">Daftar Pelanggan</h1>

            <table class="table table-wider">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Pelanggan</th>
                        <th scope="col">No Hp</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Berat</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach( $cucian as $customer)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $customer->nama }}</td>
                        <td>{{ $customer->noHp }}</td>
                        <td>{{ $customer->alamat }}</td>
                        <td>{{ $customer->berat }} Kg</td>
                        <td>Rp.{{ $customer->harga }}</td>
                        <td>
                            <div class="d-flex justify-content-inline">
                                <a href="{{ $customer->id }}/edit"  
                                    data-toggle="tooltip" data-original-title="edit">
                                    <i class="btn btn-warning btn-sm btn-action" style="color: white;">Edit</i>
                                </a>
                                
                                <a href="/laundry/{{ $customer->id }}" class="btn btn-info btn-sm btn-action" style="color: white;">Detail</a>

                                <form action="/laundry/{{ $customer->id }}" method="POST" onsubmit="return confirm('Pesanan Selesai?')">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm btn-action">Selesai</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <a href="/laundry/create" class="btn btn-primary my-3">Tambah Data</a>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .container {
        width: 100%;
    }

    .table-wider {
        margin: 20px auto; 
        border-collapse: collapse;
        border-radius: 8px;
    }

    .table th, .table td {
        border: 2px solid black;
        padding: 12px;
        text-align: left;
        color: black;
        font-weight: 600;
    }

    .table tbody {
        background-color: #f3fbfb;
    }

    .table tbody tr:hover {
        background-color: #e9ecef;
    }


    .btn {
        color: solid white;
    }

    .btn-action {
        width: 60px; 
        text-align: center;
        margin: 0px 2px;
        color: solid white;
    }
</style>
@endsection
