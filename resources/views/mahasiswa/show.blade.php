@extends('layouts.app')

@section('content')
<h4 class="mb-3">Detail Mahasiswa</h4>

<table class="table table-bordered w-50">
    <tr><th>NIM</th><td>{{ $mahasiswa->nim }}</td></tr>
    <tr><th>Nama</th><td>{{ $mahasiswa->nama }}</td></tr>
    <tr><th>Email</th><td>{{ $mahasiswa->email }}</td></tr>
    <tr><th>Jurusan</th><td>{{ $mahasiswa->jurusan }}</td></tr>
    <tr><th>Angkatan</th><td>{{ $mahasiswa->angkatan }}</td></tr>
</table>

<a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
<a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-warning">Edit</a>
@endsection