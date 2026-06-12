@extends('layouts.main')
@section('title', 'Editar Música')

@section('content')
<h1>Editar Música</h1>

<form action="{{ route('musica.update', $musica->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Título</label>
        <input type="text" name="titulo" class="form-control" value="{{ $musica->titulo }}" required>
    </div>
    <div class="mb-3">
        <label>Artista</label>
        <input type="text" name="artista" class="form-control" value="{{ $musica->artista }}">
    </div>
    <div class="mb-3">
        <label>Álbum</label>
        <input type="text" name="album" class="form-control" value="{{ $musica->album }}">
    </div>

    {{-- Campo de Status --}}
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="pendente" {{ $musica->status === 'pendente' ? 'selected' : '' }}>Pendente</option>
            <option value="ensaio" {{ $musica->status === 'ensaio' ? 'selected' : '' }}>Em Ensaio</option>
            <option value="pronta" {{ $musica->status === 'pronta' ? 'selected' : '' }}>Pronta</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Link da Cifra</label>
        <input type="url" name="link_cifra" class="form-control" value="{{ $musica->link_cifra }}">
    </div>
    <div class="mb-3">
        <label>Link Spotify</label>
        <input type="url" name="link_spotify" class="form-control" value="{{ $musica->link_spotify }}">
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
</form>
@endsection
