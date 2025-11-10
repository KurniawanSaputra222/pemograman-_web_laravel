@extends('layouts.main')

@section('content')
<div class="container text-center my-5">
    <h1>Ini About Page</h1>
    <a href="/home" class="btn btn-link">Home Page</a>
    <a href="/form" class="btn btn-link">Form Page</a>

    <ul class="list-unstyled">
        <li>Nama: {{ $nama }}</li>
        <li>Email: {{ $email }}</li>
    </ul>


    <!-- Bagian gambar -->
    <div class="d-flex justify-content-center gap-4 mt-4">
        <div class="image-container">
            <img src="{{ asset('images/gambar1.png') }}" alt="About Us 1">
            <div class="caption">Gambar 1 - Nico Gunawan Purba</div>
        </div>

        <div class="image-container">
            <img src="{{ asset('images/gambar2.png') }}" alt="About Us 2">
            <div class="caption">Gambar 2 - Wayang</div>
        </div>
        <div class="image-container">
            <img src="{{ asset('images/gambar3.png') }}" alt="About Us 3">
            <div class="caption">Gambar 3 - Afnan Yazid Pradana</div>
        </div>
    </div>
</div>
@endsection