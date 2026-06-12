@extends('layouts.main')
@section('title', 'Editar Setlist')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Editar Setlist</h1>

    <form action="{{ route('setlist.update', $setlist->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nome do setlist --}}
        <div class="mb-3">
            <label for="nome" class="form-label">Nome do Setlist</label>
            <input 
                type="text" 
                id="nome" 
                name="nome" 
                class="form-control @error('nome') is-invalid @enderror" 
                value="{{ old('nome', $setlist->nome) }}" 
                required
            >
            @error('nome')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Descrição --}}
        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea 
                id="descricao" 
                name="descricao" 
                class="form-control @error('descricao') is-invalid @enderror" 
                rows="3"
            >{{ old('descricao', $setlist->descricao) }}</textarea>
            @error('descricao')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select 
                id="status" 
                name="status" 
                class="form-select @error('status') is-invalid @enderror" 
                required
            >
                <option value="ativa" {{ old('status', $setlist->status) == 'ativa' ? 'selected' : '' }}>Ativa</option>
                <option value="inativa" {{ old('status', $setlist->status) == 'inativa' ? 'selected' : '' }}>Inativa</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Músicas com Select2 --}}
        <div class="mb-3">
            <label for="musicas" class="form-label">Músicas (Segure CTRL para selecionar múltiplas músicas)</label>
            <select 
                id="musicas" 
                name="musicas[]" 
                class="form-select select2 @error('musicas') is-invalid @enderror" 
                multiple
            >
                @foreach($musicas as $musica)
                    <option value="{{ $musica->id }}"
                        {{ in_array($musica->id, $setlist->musicas->pluck('id')->toArray()) ? 'selected' : '' }}>
                        {{ $musica->titulo }} - {{ $musica->artista }}
                    </option>
                @endforeach
            </select>
            @error('musicas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Botões --}}
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="{{ route('setlist.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </form>
</div>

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
