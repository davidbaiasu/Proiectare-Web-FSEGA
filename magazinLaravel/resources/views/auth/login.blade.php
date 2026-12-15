@extends('layouts.shop')

@section('content')
    <h1>Login</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('user.login.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nume</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Parolă</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="mt-3">Nu ai cont? <a href="{{ route('user.register') }}">Creează cont</a></p>
@endsection