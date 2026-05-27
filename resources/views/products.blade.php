@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div>
    <h2>Daftar Produk</h2>
    <ul>
        @foreach ($products as $product)
            <li>{{ $product }}</li>
        @endforeach
    </ul>
</div>
@endsection