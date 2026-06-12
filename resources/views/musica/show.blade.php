@extends('layouts.main')

@section('title', 'Detalhes da Música')

@section('content')
<div class="container my-4">
    <h2>{{ $musica->titulo }}</h2>
    <p><strong>Artista:</strong> {{ $musica->artista ?? '-' }}</p>
    <p><strong>Álbum:</strong> {{ $musica->album ?? '-' }}</p>
    @php
    $statusCores = [
        'pendente' => 'text-danger fw-bold',
        'ensaio' => 'text-warning fw-bold',
        'pronta' => 'text-success fw-bold',
    ];
@endphp
    <p><strong>Status:</strong> 
    <span class="{{ $statusCores[$musica->status] ?? 'text-muted' }}">
        {{ ucfirst($musica->status ?? 'Não definido') }}
    </span>
    </p>

    <div class="mb-3">
        @if($musica->link_cifra)
            <a href="{{ $musica->link_cifra }}" target="_blank" class="btn btn-outline-primary btn-sm">Ver Cifra</a>
        @endif
        @if($musica->link_spotify)
            <a href="{{ $musica->link_spotify }}" target="_blank" class="btn btn-outline-success btn-sm">Spotify</a>
        @endif
    </div>

    <a href="{{ route('musica.edit', $musica->id) }}" class="btn btn-warning btn-sm">Editar</a>

    <form action="{{ route('musica.destroy', $musica->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Tem certeza que deseja excluir esta música?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
    </form>

    <a href="{{ route('musica.index') }}" class="btn btn-secondary btn-sm">Voltar</a>
</div>
@endsection
