@extends('layouts.shop')

@section('content')
    <h1>Cont nou</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('user.register.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nume</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Parolă</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Confirmă parola</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Creează cont</button>
    </form>

    <p class="mt-3">Ai deja cont? <a href="{{ route('user.login') }}">Login</a></p>
@endsection