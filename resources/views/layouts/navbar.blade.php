<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-body">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        {{-- Logo e nome do app  --}}
        <div class="d-flex flex-grow-1 justify-content-left">
            <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none">
                
                <span class="navbar-brand ms-2 mb-0">BandManager</span>
            </a>
        </div>

        {{-- Botão mobile p responsividade --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Itens da navbar --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                {{-- Somente para usuários logados --}}
                @auth
                    <li class="nav-item">
                        <a class="{{ Request::routeIs('musica.*') ? 'nav-link active' : 'nav-link' }}"
                           href="{{ route('musica.index') }}">
                            Músicas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="{{ Request::routeIs('banda.*') ? 'nav-link active' : 'nav-link' }}"
                           href="{{ route('banda.index') }}">
                            Minha Banda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="{{ Request::routeIs('setlist.*') ? 'nav-link active' : 'nav-link' }}"
                           href="{{ route('setlist.index') }}">
                            Setlists
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="{{ Request::routeIs('compromisso.*') ? 'nav-link active' : 'nav-link' }}"
                           href="{{ route('compromisso.index') }}">
                            Compromissos
                        </a>
                    </li>
                @endauth

                {{-- Para quem NÃO está logado --}}
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Entrar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Cadastrar</a>
                    </li>
                @endguest

                {{-- Dropdown de usuário logado --}}
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                           aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Sair</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
