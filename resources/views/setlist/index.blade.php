@extends('layouts.main')

@section('title', 'Setlists')

@section('content')
<div class="container my-4">
    <h2 class="text-center mb-4">Setlists</h2>

    @if(session('msg'))
        <div class="alert alert-success text-center">{{ session('msg') }}</div>
    @endif

    <div class="btn-group-flex mb-4">
        <a href="{{ route('setlist.create') }}" class="btn btn-primary">Adicionar Setlist</a>
    </div>

    @if($setlists && count($setlists) > 0)
        <ul class="list-group shadow-sm">
            @foreach($setlists as $setlist)
                <li class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-2 rounded-3 shadow-sm p-3">
                    <div class="mb-2 mb-md-0">
                        <strong>{{ $setlist->nome }}</strong><br>
                        <small class="text-muted">{{ count($setlist->musicas) }} músicas</small><br>
                        <span class="badge {{ $setlist->status == 'ativa' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($setlist->status) }}
                        </span>
                    </div>

                    <div class="btn-group-flex mt-2 mt-md-0">
                        <a href="{{ route('setlist.show', $setlist->id) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('setlist.edit', $setlist->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('setlist.destroy', $setlist->id) }}" method="POST" class="d-inline-block"
                              onsubmit="return confirm('Deseja realmente excluir esta setlist?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-center text-muted mt-4">Ainda não há setlists cadastradas.</p>
    @endif
</div>
@endsection
