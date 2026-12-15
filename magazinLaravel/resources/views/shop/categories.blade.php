@extends('layouts.shop')

@section('content')
    <h1>Categorii</h1>
    <div class="list-group">
        @foreach ($categories as $category)
            <a href="{{ route('user.shop.category', $category->id) }}" class="list-group-item list-group-item-action">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
@endsection