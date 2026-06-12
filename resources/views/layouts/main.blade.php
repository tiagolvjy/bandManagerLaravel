<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BandManager')</title>

    <!-- Select2 para seleção de musicas-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
          crossorigin="anonymous">

    <!-- CSS Custom -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Navbar principal --}}
    @include('layouts.navbar')

    @if (session('success'))
        <div class="alert alert-success text-center" id="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger text-center" id="alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning-main text-center" id="alert-warning-main">
            {{ session('warning') }}
        </div>
    @endif

    @if (session('msg'))
        <div class="alert alert-warning-main text-center" id="alert-msg">
            {{ session('msg') }}
        </div>
    @endif

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const alerts = document.querySelectorAll(".alert");
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = "opacity 0.6s ease";
                    alert.style.opacity = "0";
                    setTimeout(() => alert.remove(), 600);
                }, 4000);
            });
        });
    </script>



    {{-- Conteúdo das páginas --}}
    <main class="container my-4 flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer fixo --}}
    <footer class="bg-dark text-light text-center py-3 mt-auto">
        <p class="mb-1">BandManager © {{ date('Y') }} — Sistema de gerenciamento de bandas</p>
        <small>Projeto em desenvolvimento :)</small>
    </footer>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" 
            crossorigin="anonymous"></script>

    <!-- Scripts Select2 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 
    <!-- Scripts Custom -->
    <script src="{{ asset('js/scripts.js') }}"></script>




</body> 
</html>
