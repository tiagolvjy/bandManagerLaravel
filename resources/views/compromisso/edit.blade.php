@extends('layouts.main')

@section('title', 'Editar Compromisso')

@section('content')
<h1>Editar Compromisso</h1>

<form action="{{ route('compromisso.update', $compromisso->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" value="{{ $compromisso->nome }}" required>
    </div>
    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control">{{ $compromisso->descricao }}</textarea>
    </div>
    <div class="mb-3">
        <label>Data</label>
        <input type="datetime-local" name="data" class="form-control"
               value="{{ \Carbon\Carbon::parse($compromisso->data)->format('Y-m-d\TH:i') }}" required>
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="{{ route('compromisso.index') }}" class="btn btn-secondary ms-2">Voltar</a>
</form>
@endsection
