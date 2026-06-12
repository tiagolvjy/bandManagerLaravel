@extends('layouts.main')

@section('title', 'Minha Banda')

@section('content')
<div class="container my-5">

    {{-- Cartão da Banda --}}
    <div class="card shadow-lg p-4 border-0 rounded-4">

        <div class="text-center mb-4">
        <img src="{{ $banda->foto && $banda->foto !== 'default.png' ? asset('img/bandas/' . $banda->foto) : 'https://cdn-icons-png.flaticon.com/512/1753/1753311.png' }}"
                 alt="Foto da Banda"
                 class="img-fluid rounded mb-3"
                 style="max-height: 250px; object-fit: cover;">
            <h2 class="fw-bold">{{ $banda->nome }}</h2>
            <p class="descricao-texto mx-auto" style="max-width: 700px;">
                {{ $banda->descricao ?? 'Sem descrição disponível.' }}
            </p>
        </div>

        <hr>

        {{-- MEMBROS --}}   
        <h4 class="mt-4 mb-3 text-center">Membros</h4>
        @if($banda->membros && $banda->membros->count() > 0)
            <div class="row justify-content-center">
                @foreach($banda->membros as $membro)
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="membro-card">
                            <img src="{{ asset('img/icons/user.png') }}" alt="Membro"
                                 style="width: 45px; height: 45px;">
                            <h6 class="mt-2 mb-0">{{ $membro->nome ?? '-' }}</h6>
                            <small class="text-muted">{{ $membro->funcao ?? 'Membro' }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-muted">Nenhum membro cadastrado.</p>
        @endif  

        <hr>

        {{-- REDES SOCIAIS --}}
        <h4 class="mt-4 mb-3 text-center">🌐 Redes Sociais</h4>
        @if($banda->redes && $banda->redes->count() > 0)
            <div class="d-flex justify-content-center flex-wrap gap-4">
                @foreach($banda->redes as $rede)
                    @php
                        $nome = strtolower($rede->nome ?? '');
                        $url = $rede->url ?? '';
                        $urlValida = filter_var($url, FILTER_VALIDATE_URL);

                        switch (true) {
                            case str_contains($nome, 'instagram'):
                                $icone = asset('img/icons/instagram.png');
                                break;
                            case str_contains($nome, 'spotify'):
                                $icone = asset('img/icons/spotify.png');
                                break;
                            case str_contains($nome, 'tiktok'):
                                $icone = asset('img/icons/tiktok.png');
                                break;
                            default:
                                $icone = asset('img/icons/globo.png');
                                break;
                        }

                        $link = $urlValida ? $url : route('banda.edit', $banda->id);
                    @endphp

                    <a href="{{ $link }}" target="_blank" class="text-decoration-none">
                        <img src="{{ $icone }}"
                            alt="{{ ucfirst($rede->nome) }}"
                            title="{{ ucfirst($rede->nome) }}"
                            style="width: 40px; height: 40px;">
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center text-muted">Nenhum link cadastrado.</div>
        @endif


        <hr>

        {{-- BOTÕES --}}
        <div class="btn-group-flex mt-4">
            <a href="{{ route('banda.edit', $banda->id) }}" class="btn btn-warning">Editar Banda</a>
            <a href="{{ route('musica.index') }}" class="btn btn-secondary">Músicas</a>
            <a href="{{ route('setlist.index') }}" class="btn btn-secondary">Setlists</a>
            <a href="{{ route('compromisso.index') }}" class="btn btn-secondary">Compromissos</a>
            <a href="{{ route('home') }}" class="btn btn-secondary-me-2">Voltar</a>
        </div>
    </div>
</div>
@endsection
