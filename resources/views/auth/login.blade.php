@extends('layouts.main')
@section('title','Login')

@section('content')
<h1>Login</h1>


<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <label>Senha</label>
        <input type="password" name="password" class="form-control" required>
        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Entrar</button>
    <a href="{{ route('register') }}" class="btn btn-link">Cadastrar</a>
</form>
    
@endsection
