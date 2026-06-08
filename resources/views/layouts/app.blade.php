<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ConectaLocal')</title>
    <link rel="stylesheet" href="{{ asset('css/conectalocal.css') }}">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('conectalocal-logo.png') }}" alt="ConectaLocal">
            <span>ConectaLocal</span>
        </a>
        <nav>
            <a href="{{ route('home') }}">Servicios</a>
            @auth
                <a href="{{ route('dashboard') }}">Panel</a>
                <a href="{{ route('requests.index') }}">Solicitudes</a>
                <a href="{{ route('history.index') }}">Historial</a>
                <a href="{{ route('profile.edit') }}">Perfil</a>
                @role('administrador')
                    <a href="{{ route('admin.index') }}">Admin</a>
                @endrole
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-button">Salir</button>
                </form>
            @else
                <a href="{{ route('login') }}">Ingresar</a>
                <a class="button button-small" href="{{ route('register') }}">Registro</a>
            @endauth
        </nav>
    </header>

    <main class="page">
        @if (session('status'))
            <div class="notice">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="notice notice-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
