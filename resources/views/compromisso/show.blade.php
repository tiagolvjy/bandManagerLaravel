@extends('layouts.main')

@section('title', 'Detalhes do Compromisso')

@section('content')
<div class="container my-4">


    <h2>{{ $compromisso->nome }}</h2>
    <p><strong>Descrição:</strong> {{ $compromisso->descricao ?? 'Sem descrição' }}</p>
    <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($compromisso->data)->format('d/m/Y H:i') }}</p>

    <div class="mt-3">
        <a href="{{ route('compromisso.edit', $compromisso->id) }}" class="btn btn-warning me-2">Editar</a>

        <form action="{{ route('compromisso.destroy', $compromisso->id) }}" method="POST" class="d-inline-block"
              onsubmit="return confirm('Tem certeza que deseja excluir este compromisso?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Excluir</button>
        </form>

        <a href="{{ route('compromisso.index') }}" class="btn btn-secondary ms-2">Voltar</a>
    </div>
</div>
@endsection
