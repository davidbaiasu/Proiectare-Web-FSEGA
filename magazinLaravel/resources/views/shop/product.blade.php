@extends('layouts.shop')

@section('content')
    <h1>{{ $product->name }}</h1>
    <p>Preț: {{ $product->price }} lei</p>
    <p>Stoc: {{ $product->quantity }}</p>

    <form action="{{ url('/cart') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit" class="btn btn-primary">Adaugă în coș</button>
    </form>

    <a href="{{ route('user.shop.category', $product->category_id) }}">Înapoi la produse</a>
@endsection