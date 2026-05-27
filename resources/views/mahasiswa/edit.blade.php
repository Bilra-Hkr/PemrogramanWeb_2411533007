@extends('layouts.app')

@section('content')
<h4 class="mb-3">Edit Mahasiswa</h4>

<form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
    @csrf
    @method('PUT')
    @include('mahasiswa._form')
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-warning">Perbarui</button>
</form>
@endsection