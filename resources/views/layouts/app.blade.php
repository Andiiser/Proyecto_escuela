<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') - Sistema de registro institucional</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <div>
            <h1>Sistema de registro institucional</h1>
            <p>I.E. Manuel José del Castillo</p>
        </div>
        <div class="usuario-sesion">
            <span>{{ auth()->user()->name }}
                <span class="etiqueta etiqueta-{{ auth()->user()->rol }}">{{ ucfirst(auth()->user()->rol) }}</span>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-salir">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <nav class="menu">
        <a href="{{ route('panel') }}" class="{{ request()->routeIs('panel') ? 'activo' : '' }}">Inicio</a>
        <a href="{{ route('estudiantes.index') }}" class="{{ request()->routeIs('estudiantes.*') ? 'activo' : '' }}">Estudiantes</a>
        <a href="{{ route('matriculas.index') }}" class="{{ request()->routeIs('matriculas.*') ? 'activo' : '' }}">Matrículas</a>
        <a href="{{ route('pagos.index') }}" class="{{ request()->routeIs('pagos.*') ? 'activo' : '' }}">Pagos</a>
        @if (auth()->user()->esAdmin())
            <a href="{{ route('cursos.index') }}" class="{{ request()->routeIs('cursos.*') ? 'activo' : '' }}">Cursos</a>
            <a href="{{ route('usuarios.index') }}" class="{{ request()->routeIs('usuarios.*') ? 'activo' : '' }}">Usuarios</a>
        @endif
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
</body>
</html>