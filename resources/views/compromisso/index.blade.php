@extends('layouts.main')

@section('title', 'Compromissos')

@section('content')
<div class="container my-4">
    <h2>Meus Compromissos</h2>

    <a href="{{ route('compromisso.create') }}" class="btn btn-primary mb-3">Adicionar Compromisso</a>

    @if($compromissos && count($compromissos) > 0)
        <ul class="list-group">
            @foreach($compromissos as $compromisso)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div style="max-width: 60%;">
                        <strong>{{ $compromisso->nome }}</strong> - {{ \Carbon\Carbon::parse($compromisso->data)->format('d/m/Y H:i') }}
                        <br>
                        {{ \Illuminate\Support\Str::limit($compromisso->descricao ?? '-', 60, '...') }}
                    </div>
                    <div class="text-end d-flex flex-wrap justify-content-end gap-2">
                        <a href="{{ route('compromisso.show', $compromisso->id) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('compromisso.edit', $compromisso->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('compromisso.destroy', $compromisso->id) }}" method="POST"
                            class="d-inline-block"
                            onsubmit="return confirm('Deseja realmente excluir este compromisso?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p>Não há compromissos cadastrados.</p>
    @endif
</div>
@endsection
