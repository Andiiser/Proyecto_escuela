<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Andrea Camila Serna Sierra">
    <title>@yield('titulo', 'Inicio') - Sistema de registro institucional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <div class="logo">
            <span class="material-symbols-outlined">school</span>
            <h1>Sistema de registro institucional</h1>
        </div>
        <div class="usuario-sesion">
            @php($rolTexto = auth()->user()->esAdmin() ? 'Administrador' : 'Secretaría')
            <span>{{ auth()->user()->name }}</span>
            @if (auth()->user()->name !== $rolTexto)
                <span class="etiqueta">{{ $rolTexto }}</span>
            @endif
        </div>
    </header>

    <div class="contenido">
        <nav class="menu">
            <h4>Principal</h4>
            <ul>
                <li class="{{ request()->routeIs('panel') ? 'activo' : '' }}"><a href="{{ route('panel') }}">
                    <span class="material-symbols-outlined">dashboard</span> Panel principal</a></li>
                <li class="{{ request()->routeIs('estudiantes.*') ? 'activo' : '' }}"><a href="{{ route('estudiantes.index') }}">
                    <span class="material-symbols-outlined">groups</span> Estudiantes</a></li>
                <li class="{{ request()->routeIs('matriculas.*') ? 'activo' : '' }}"><a href="{{ route('matriculas.index') }}">
                    <span class="material-symbols-outlined">how_to_reg</span> Matrículas</a></li>
                <li class="{{ request()->routeIs('pagos.*') ? 'activo' : '' }}"><a href="{{ route('pagos.index') }}">
                    <span class="material-symbols-outlined">payments</span> Pagos y pensiones</a></li>
                <li class="{{ request()->routeIs('reportes.*') ? 'activo' : '' }}"><a href="{{ route('reportes.salon') }}">
                    <span class="material-symbols-outlined">bar_chart</span> Listados por salón</a></li>
            </ul>

            @if (auth()->user()->esAdmin())
                <h4>Administración</h4>
                <ul>
                    <li class="{{ request()->routeIs('cursos.*') ? 'activo' : '' }}"><a href="{{ route('cursos.index') }}">
                        <span class="material-symbols-outlined">list</span> Cursos y salones</a></li>
                    <li class="{{ request()->routeIs('usuarios.*') ? 'activo' : '' }}"><a href="{{ route('usuarios.index') }}">
                        <span class="material-symbols-outlined">manage_accounts</span> Usuarios</a></li>
                </ul>
            @endif

            <h4>Cuenta</h4>
            <ul>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"><span class="material-symbols-outlined">logout</span> Cerrar sesión</button>
                    </form>
                </li>
            </ul>
        </nav>

        <main>
            @if (session('estado'))
                <div class="alerta alerta-exito">{{ session('estado') }}</div>
            @endif
            @if ($errors->has('estado'))
                <div class="alerta alerta-error">{{ $errors->first('estado') }}</div>
            @endif

            @yield('contenido')
        </main>
    </div>

    <footer>
        <p>Sistema de registro institucional</p>
        <p>Versión 1.0 · {{ now()->year }}</p>
    </footer>
</body>
</html>