<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Resort Digital')</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f9; color: #1f2937; margin: 0; padding: 0; }
        header { background: #0f172a; color: #fff; padding: 1rem 2rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
        nav { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; }
        nav a, nav button { color: #e2e8f0; text-decoration: none; padding: 0.4rem 0.75rem; border-radius: 0.375rem; font-size: 0.9rem; background: transparent; border: 1px solid #334155; cursor: pointer; }
        nav a:hover, nav button:hover { background: #1e293b; color: #fff; }
        main { max-width: 780px; margin: 2.5rem auto; background: #fff; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06); }
        h1 { margin-top: 0; color: #0f172a; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.9rem 1rem; border-radius: 0.5rem; margin-bottom: 1.25rem; font-weight: 600; }
        .alert-info { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; padding: 0.9rem 1rem; border-radius: 0.5rem; margin-top: 1.25rem; font-size: 0.9rem; }
        .field { margin-bottom: 1rem; }
        .field label { display: block; font-weight: 600; margin-bottom: 0.35rem; }
        .field input { width: 100%; box-sizing: border-box; padding: 0.6rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.375rem; }
        .btn { background: #0f172a; color: #fff; border: none; padding: 0.65rem 1.25rem; border-radius: 0.375rem; cursor: pointer; font-weight: 600; }
        .btn:hover { background: #1e293b; }
        .badge { display: inline-block; padding: 0.25rem 0.6rem; border-radius: 999px; font-size: 0.8rem; background: #e2e8f0; color: #0f172a; }
    </style>
</head>
<body>
    {{-- Barra de navegación común para probar todas las zonas del resort --}}
    <header>
        <strong>Resort Digital</strong>
        <nav>
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('panel') }}">Mi Habitación (/panel)</a>
            <a href="{{ route('casino') }}">Casino (/casino)</a>
            <a href="{{ route('admin') }}">Dirección (/admin)</a>

            @auth
                <span class="badge">{{ auth()->user()->name }} ({{ auth()->user()->age }} años)</span>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endauth
        </nav>
    </header>

    <main>
        {{-- Mostramos alertas de acceso denegado enviadas por los middlewares --}}
        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
