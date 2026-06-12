@extends('layouts.main')

@section('title', 'Criar Compromisso')

@section('content')
<h1>Criar Compromisso</h1>

<form action="{{ route('compromisso.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Data</label>
        <input type="datetime-local" name="data" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="{{ route('compromisso.index') }}" class="btn btn-secondary ms-2">Voltar</a>
</form>
@endsection
