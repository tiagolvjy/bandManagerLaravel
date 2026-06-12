@extends('layouts.main')
@section('title', 'Minha Banda')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Minha Banda</h1>
    <a href="{{ route('banda.create') }}" class="btn btn-primary">Criar Banda</a>
</div>

@if($banda ?? false)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $banda->nome }}</h5>
            <p class="card-text">{{ $banda->descricao }}</p>
            <a href="{{ route('banda.edit', $banda->id) }}" class="btn btn-info">Editar</a>
        </div>
    </div>
@else
    <p>Você ainda não possui uma banda.</p>
@endif
@endsection
