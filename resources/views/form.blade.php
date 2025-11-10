@extends('layouts.app')

@section('content')
<h1>Form Tambah Mahasiswa</h1>

@if (session('success'))
<p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ url('/form') }}" method="POST">
    @csrf
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>NIM:</label><br>
    <input type="text" name="nim" required><br><br>

    <label>Jurusan:</label><br>
    <input type="text" name="jurusan" required><br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="{{ url('/table') }}">Cek Yang Sudah Mengisi Form</a>

@endsection