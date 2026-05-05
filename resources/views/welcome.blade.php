@extends('layouts.app')

@section('title', 'Maxx Laundry')

@section('content')
    <div class="container d-flex flex-column justify-content-center align-items-center" style="height: 70vh;">
        <div class="logo">
            <img src="{{ url('images/logo.jpg') }}" alt="Logo" style="width: 300px; mix-blend-mode: darken;">
        </div>
        <div class="merk mt-3" style="color: blue;">
            <h1>Maxx Laundry</h1>
        </div>
    </div>

    <!-- Include Bootstrap CSS and JS in the layout if not already included -->
    @push('styles')
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">
        <style>
            html, body {
                background-color: #bae8e8;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                margin: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                height: 100vh;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    @endpush
@endsection

