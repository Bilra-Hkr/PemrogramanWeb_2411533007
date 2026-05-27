@extends('layouts.app')

@section('content')
<h4 class="mb-3">Tambah Mahasiswa</h4>

<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    @include('mahasiswa._form')
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection