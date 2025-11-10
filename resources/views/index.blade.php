@extends('layouts.app')

@section('content')
<h1>Data Mahasiswa</h1>

@if (session('success'))
<p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ url('/form') }}">+ Tambah Data Form</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>

    @forelse ($mahasiswa as $mhs)
    <tr>
        <td>{{ $mhs->id }}</td>
        <td>{{ $mhs->nama }}</td>
        <td>{{ $mhs->nim }}</td>
        <td>{{ $mhs->jurusan }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="4">Belum ada data mahasiswa.</td>
    </tr>
    @endforelse
</table>
@endsection