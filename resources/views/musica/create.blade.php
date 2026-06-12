@extends('layouts.main')
@section('title', 'Adicionar Música')

@section('content')
<h1>Adicionar Música</h1>

<form action="{{ route('musica.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Título</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Artista</label>
        <input type="text" name="artista" class="form-control">
    </div>
    <div class="mb-3">
        <label>Álbum</label>
        <input type="text" name="album" class="form-control">
    </div>
    <div class="mb-3">
        <label>Link da Cifra</label>
        <input type="url" name="link_cifra" class="form-control">
    </div>
    <div class="mb-3">
        <label>Link Spotify</label>
        <input type="url" name="link_spotify" class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="{{ route('musica.index') }}" class="btn btn-secondary">Voltar</a>
    </div>
</form>
@endsection
