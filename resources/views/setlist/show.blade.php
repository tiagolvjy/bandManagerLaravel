@extends('layouts.main')

@section('title', 'Detalhes da Setlist')

@section('content')
<div class="container my-4">
    @if(session('msg'))
        <div class="alert alert-success">{{ session('msg') }}</div>
    @endif

    <h2>{{ $setlist->nome }}</h2>
    <p class="descricao-texto"><strong>Descrição:</strong> {{ $setlist->descricao ?? '-' }}</p>
    <p>
        <strong>Status:</strong>
        <span class="badge {{ $setlist->status == 'ativa' ? 'bg-success' : 'bg-secondary' }}">
            {{ ucfirst($setlist->status) }}
        </span>
    </p>

    <h4 class="mt-4">Músicas na Setlist</h4>
    @if($setlist->musicas && $setlist->musicas->count() > 0)
        <ul class="list-group mb-3">
            @foreach($setlist->musicas as $musica)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $musica->titulo }} - {{ $musica->artista ?? '-' }}
                    <form action="{{ route('setlist.removeMusica', [$setlist->id, $musica->id]) }}" method="POST" class="d-inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Remover</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @else
        <p>Não há músicas nessa setlist.</p>
    @endif

    <a href="{{ route('setlist.index') }}" class="btn btn-secondary">Voltar</a>
</div>
@endsection
