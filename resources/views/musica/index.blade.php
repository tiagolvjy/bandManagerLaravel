@extends('layouts.main')
@section('title', 'Músicas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Músicas</h1>
    <a href="{{ route('musica.create') }}" class="btn btn-primary">Adicionar Música</a>
</div>

@if(count($musicas) > 0)
<div class="table-responsive">
    <table class="table align-middle text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Artista</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($musicas as $musica)
            <tr>
                <td>{{ $loop->index + 1 }}</td>
                <td class="text-break">{{ $musica->titulo }}</td>
                <td class="text-break">{{ $musica->artista }}</td>
                <td>{{ ucfirst($musica->status) }}</td>
                <td class="d-flex flex-wrap justify-content-center gap-2">
                    {{-- Botão Ver --}}
                    <a href="{{ route('musica.show', $musica->id) }}" class="btn btn-success text-white">Ver</a>

                    {{-- Botão Editar --}}
                    <a href="{{ route('musica.edit', $musica->id) }}" class="btn btn-warning">Editar</a>

                    {{-- Botão Remover --}}
                    <form action="{{ route('musica.destroy', $musica->id) }}" method="POST"
                          onsubmit="return confirm('Tem certeza que deseja remover esta música?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Remover</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<p>Nenhuma música cadastrada ainda.</p>
@endif
@endsection
