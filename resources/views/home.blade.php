@extends('layouts.main')

@section('title', 'Home - BandManager')

@section('content')
<div class="text-center">
    <h1>Olá, {{ $user->name }}!</h1>

    @if($banda)
        <div class="my-4">
        <img src="{{ $banda->foto && $banda->foto !== 'default.png' ? asset('img/bandas/' . $banda->foto) : 'https://cdn-icons-png.flaticon.com/512/1753/1753311.png' }}" 
            alt="Foto da Banda" class="img-fluid rounded" style="max-height: 200px;">

            <h2 class="mt-2">{{ $banda->nome }}</h2>
        </div>

        <div class="row justify-content-center">
        {{-- Música do Dia --}}
        <div class="col-md-5 mb-3 d-flex">
            <div class="card flex-fill d-flex flex-column">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5>Música do Dia</h5>
                        @if($musicaDoDia)
                            <p class="mb-1"><strong>{{ $musicaDoDia->titulo }}</strong> - {{ $musicaDoDia->artista }}</p>
                            <p class="mb-1">
                                {{ $musicaDoDia->album ?? 'Álbum não informado' }}
                            </p>
                        @else
                            <p>Sem música cadastrada</p>
                        @endif
                    </div>

                    <div class="mt-auto text-center">
                        @if($musicaDoDia)
                            <a href="{{ route('musica.show', $musicaDoDia->id) }}" class="btn btn-primary btn-sm w-50">Ver música</a>
                        @else
                            <a href="{{ route('musica.index') }}" class="btn btn-outline-primary btn-sm w-50">Adicionar Música</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

            {{-- Próximo Compromisso --}}
            <div class="col-md-5 mb-3 d-flex">
                <div class="card flex-fill d-flex flex-column">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5>Próximo Compromisso</h5>
                            @if($proximoCompromisso)
                                <p>{{ $proximoCompromisso->nome }}</p>
                                <p>{{ \Carbon\Carbon::parse($proximoCompromisso->data)->format('d/m/Y H:i') }}</p>
                            @else
                                <p>Sem compromissos agendados</p>
                            @endif
                        </div>

                        <div class="mt-auto text-center">
                            @if($proximoCompromisso)
                                <a href="{{ route('compromisso.show', $proximoCompromisso->id) }}" class="btn btn-primary btn-sm w-50">Ver compromisso</a>
                            @else
                                <a href="{{ route('compromisso.create') }}" class="btn btn-outline-primary btn-sm w-50">Adicionar Compromisso</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Links rápidos --}}
        <div class="btn-group-flex mt-4">
            <a href="{{ route('banda.edit', $banda->id) }}" class="btn btn-warning">Editar Banda</a>
            <a href="{{ route('setlist.index') }}" class="btn btn-secondary">Ver Setlist</a>
            <a href="{{ route('musica.index') }}" class="btn btn-secondary">Minhas Músicas</a>
        </div>

    @else
        <p>Você ainda não possui uma banda cadastrada. <a href="{{ route('banda.create') }}">Criar Banda</a></p>
    @endif
</div>
@endsection
