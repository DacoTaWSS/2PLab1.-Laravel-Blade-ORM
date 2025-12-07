<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Blog</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('styles')
</head>
<body>

<header class="container">
    <nav>
        <ul>
            <li><strong>Laravel Blog</strong></li>
        </ul>
        <ul>
            <li><a href="{{ route('posts.index') }}">Inicio</a></li>

            @auth
                @if(auth()->user()->isAdmin())
                    <li><a href="/admin">Usuarios</a></li>
                @endif

                @if(auth()->user()->isEditor())
                    <li><a href="{{ route('posts.create') }}">Nuevo Post</a></li>
                @endif

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button>Salir</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Registro</a></li>
            @endauth
        </ul>

        @auth
            @if(auth()->user()->isAdmin())
                <li><a href="/admin">Panel de usuarios</a></li>
            @endif

            @if(auth()->user()->isAdmin() || auth()->user()->isEditor())
                <li><a href="{{ route('posts.create') }}">Nueva publicación</a></li>
            @endif

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button>Salir</button>
                </form>
            </li>
        @else
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}">Registro</a></li>
        @endauth

    </nav>
</header>

<main class="container">
    @yield('content')
</main>

<footer class="container">
    <small>Laravel Blog © 2025</small>
</footer>

</body>
</html>
