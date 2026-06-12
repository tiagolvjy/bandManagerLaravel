@extends('layouts.main')
@section('title', 'Criar Setlist')

@section('content')
<h1>Criar Setlist</h1>

<form action="{{ route('setlist.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nome do Setlist</label>
        <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="ativa">Ativa</option>
            <option value="inativa">Inativa</option>
        </select>
    </div>

    {{-- Campo de músicas com Select2 --}}
    <div class="mb-3">
        <label>Selecionar músicas (Segure CTRL para selecionar múltiplas músicas)</label>
        <select name="musicas[]" id="musicas" class="form-select select2" multiple>
            @foreach($musicas as $musica)
                <option value="{{ $musica->id }}">{{ $musica->titulo }} - {{ $musica->artista }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="{{ route('setlist.index') }}" class="btn btn-secondary">Voltar</a>
</form>

{{-- Script do Select2 --}}
@push('scripts')
<script>
    $(document).ready(function() {
        $('#musicas').select2({
            placeholder: "Selecione as músicas...",
            allowClear: true,
            width: '100%',
        });
    });
</script>
@endpush
@endsection
