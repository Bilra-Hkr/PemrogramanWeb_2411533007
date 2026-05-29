@extends('layouts.app')

@section('title', 'Products')

@section('content')

<ul>
@foreach ($products as $product)
<li>{{ $product }}</li>
@endforeach
</ul>

@endsection

{{-- <!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
</head>
<body>
    <h1>Daftar Produk</h1>

    <ul>
        @foreach ($products as $product)
            <li>{{ $product }}</li>
        @endforeach
    </ul>
</body>
</html> --}}
