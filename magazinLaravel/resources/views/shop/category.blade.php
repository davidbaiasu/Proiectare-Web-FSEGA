@extends('layouts.shop')

@section('content')
    <h1>{{ $category->name }}</h1>
    <table class="table table-bordered">
        <thead>
            <tr><th>Produs</th><th>Preț</th><th></th></tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }} lei</td>
                    <td><a href="{{ route('user.shop.product', $product->id) }}" class="btn btn-primary btn-sm">Vezi</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('user.shop.categories') }}">Înapoi la categorii</a>
@endsection