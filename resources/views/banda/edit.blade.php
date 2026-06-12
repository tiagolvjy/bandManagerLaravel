@extends('layouts.main')
@section('title', 'Editar Banda')
@section('content')

<div class="container my-5">
    <div class="card shadow-sm p-4">
        <div class="d-flex align-items-center mb-4">
            <img src="{{ $banda->foto && $banda->foto !== 'default.png' 
                    ? asset('img/bandas/' . $banda->foto) 
                    : 'https://cdn-icons-png.flaticon.com/512/1753/1753311.png' }}" 
                alt="Foto da Banda" 
                class="rounded-circle me-3" 
                style="width: 100px; height: 100px; object-fit: cover;">
            <div>
                <h2 class="mb-1">{{ $banda->nome }}</h2>
                <p class="text-muted mb-0">{{ $banda->descricao ?? 'Sem descrição' }}</p>
            </div>
        </div>




        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Editar banda --}}
        <form action="{{ route('banda.update', $banda->id) }}" method="POST" enctype="multipart/form-data" class="mb-4">
            @csrf
             @method('PUT')

            <div class="mb-3">
                <label for="nome" class="form-label fw-bold">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control" value="{{ $banda->nome }}" required>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label fw-bold">Descrição</label>
                <textarea name="descricao" id="descricao" class="form-control" rows="3">{{ $banda->descricao }}</textarea>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label fw-bold">Foto</label>
                <input 
                    type="file" 
                    name="foto" 
                    id="foto" 
                    class="form-control"
                    value=""
                >
                <div id="alertFileType" class="alert alert-warning-main mt-2 d-none">
                     Apenas arquivos de imagem são permitidos (jpg, jpeg, png).
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const fotoInput = document.getElementById('foto');
                const alertBox = document.getElementById('alertFileType');

                if (fotoInput) {
                    fotoInput.addEventListener('change', function(e) {
                        const file = this.files[0];

                        this.addEventListener('click', () => {
                            this.value = null;
                            alertBox.classList.add('d-none'); 
                        }, { once: true });

                        if (file) {
                            const isImage = file.type.startsWith('image/');
                            if (!isImage) {
                                alertBox.classList.remove('d-none');
                                this.value = '';
                            } else {
                                alertBox.classList.add('d-none');
                            }
                        setTimeout(() => alertBox.classList.add('d-none'), 4000);
                        } else {
                            alertBox.classList.add('d-none');
                        }
                    });
                }
            });
            </script>

            <div class="d-flex justify-content-between">
                <a href="{{ route('banda.index') }}" class="btn btn-secondary">
                    ← Voltar
                </a>
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            </div>
        </form>


        {{-- Membros --}}
        <h4 class="mt-4 mb-2">👥 Membros da Banda</h4>
        @if($banda->membros && $banda->membros->count() > 0)
            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th>Ícone</th>
                        <th>Nome</th>
                        <th>Função</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($banda->membros as $membro)
                        <tr>
                            <td><img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="30" alt="ícone"></td>
                            <td>{{ $membro->nome ?? '-' }}</td>
                            <td>{{ $membro->funcao ?? '-' }}</td>
                            <td>
                                <button 
                                    class="btn btn-sm btn-outline-secondary btn-editar-membro" 
                                    data-id="{{ $membro->id }}"
                                    data-nome="{{ $membro->nome }}"
                                    data-funcao="{{ $membro->funcao }}">
                                    Editar
                                </button>

                                <form action="{{ route('membros.destroy', $membro->id) }}" 
                                    method="POST" 
                                    class="d-inline"
                                    onsubmit="return confirm('Tem certeza que deseja excluir este membro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted">Nenhum membro cadastrado.</p>
        @endif

        <a href="#" id="btn-add-membro" class="btn btn-outline-primary btn-sm mt-2">+ Adicionar Membro</a>

        {{-- Formulário de adicionar membro --}}
        <form id="form-add-membro" 
            action="{{ route('banda.addMembro', $banda->id) }}" 
            method="POST" 
            class="mt-3 p-3 border rounded bg-light d-none">
            @csrf
            <div class="row">
                <div class="col-md-5 mb-2">
                    <input type="text" name="nome" class="form-control" placeholder="Nome do membro" required>
                </div>
                <div class="col-md-5 mb-2">
                    <input type="text" name="funcao" class="form-control" placeholder="Função na banda" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>
            </div>
        </form>

        {{-- Formulário de editar membro --}}
        <form id="form-edit-membro" 
            method="POST" 
            class="mt-3 p-3 border rounded bg-light d-none">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="edit-membro-id">

            <div class="row">
                <div class="col-md-5 mb-2">
                    <input type="text" name="nome" id="edit-membro-nome" class="form-control" placeholder="Nome do membro" required>
                </div>
                <div class="col-md-5 mb-2">
                    <input type="text" name="funcao" id="edit-membro-funcao" class="form-control" placeholder="Função na banda" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-success">Atualizar</button>
                </div>
            </div>
        </form>


        {{-- Redes Sociais --}}
        <h4 class="mt-5 mb-2">🌐 Redes Sociais</h4>
        @if($banda->redes && $banda->redes->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>Ícone</th>
                            <th>Plataforma</th>
                            <th>Link</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($banda->redes as $rede)
                            <tr>
                                <td>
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

                                    <a href="{{ $link }}" target="_blank">
                                        <img src="{{ $icone }}" width="30" alt="{{ ucfirst($rede->nome) }}">
                                    </a>
                                </td>

                                <td>{{ ucfirst($rede->nome) }}</td>

                                <td class="text-break" style="word-break: break-word;">
                                    @if($urlValida)
                                        <a href="{{ $rede->url }}" target="_blank">{{ $rede->url }}</a>
                                    @else
                                        <span class="text-muted">sem link</span>
                                    @endif
                                </td>

                                <td>
                                    <button 
                                        class="btn btn-sm btn-outline-secondary btn-editar-rede" 
                                        data-id="{{ $rede->id }}"
                                        data-nome="{{ $rede->nome }}"
                                        data-url="{{ $rede->url }}">
                                        Editar
                                    </button>

                                    <form action="{{ route('redes.destroy', $rede->id) }}" 
                                        method="POST" 
                                        class="d-inline"
                                        onsubmit="return confirm('Tem certeza que deseja excluir esta rede social?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Nenhuma rede social cadastrada.</p>
        @endif


        <a href="#" id="btn-add-rede" class="btn btn-outline-primary btn-sm mt-2">+ Adicionar Rede</a>

        {{-- Formulário de adicionar rede --}}
            <form id="form-add-rede" 
                action="{{ route('redes.store') }}" 
                method="POST" 
                class="mt-3 p-3 border rounded bg-light d-none">
            <input type="hidden" name="banda_id" value="{{ $banda->id }}">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="nome" class="form-control" placeholder="Nome da rede (ex: Instagram)" required>
                </div>
                <div class="col-md-6 mb-2">
                    <input type="url" name="url" class="form-control" placeholder="Link da rede social" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>
            </div>
        </form>

        {{-- Form de editar rede --}}
        <form id="form-edit-rede" 
            method="POST" 
            class="mt-3 p-3 border rounded bg-light d-none">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="edit-rede-id">
            <input type="hidden" name="banda_id" value="{{ $banda->id }}">

            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="nome" id="edit-rede-nome" class="form-control" placeholder="Nome da rede" required>
                </div>
                <div class="col-md-6 mb-2">
                    <input type="url" name="url" id="edit-rede-url" class="form-control" placeholder="Link da rede" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-success">Atualizar</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- JS --}}
{{-- Script para alternar formulários --}}
<script>
    document.getElementById('btn-add-membro').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('form-add-membro').classList.toggle('d-none');
    });

    document.getElementById('btn-add-rede').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('form-add-rede').classList.toggle('d-none');
    });
    document.querySelectorAll('.btn-editar-rede').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();

        const id = this.dataset.id;
        const nome = this.dataset.nome;
        const url = this.dataset.url;

        document.getElementById('edit-rede-id').value = id;
        document.getElementById('edit-rede-nome').value = nome;
        document.getElementById('edit-rede-url').value = url;

        document.getElementById('form-edit-rede').action = `/redes/${id}`;

        document.getElementById('form-edit-rede').classList.remove('d-none');
        document.getElementById('form-add-rede').classList.add('d-none');
    });
}); 
</script>

<script>
document.querySelectorAll('.btn-editar-membro').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();

        const id = this.dataset.id;
        const nome = this.dataset.nome;
        const funcao = this.dataset.funcao;

        document.getElementById('edit-membro-id').value = id;
        document.getElementById('edit-membro-nome').value = nome;
        document.getElementById('edit-membro-funcao').value = funcao;

        document.getElementById('form-edit-membro').action = `/membros/${id}`;

        document.getElementById('form-edit-membro').classList.remove('d-none');
        document.getElementById('form-add-membro').classList.add('d-none');
    });
});
</script>
@endsection 