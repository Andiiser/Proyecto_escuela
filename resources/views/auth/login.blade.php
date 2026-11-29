<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Andrea Camila Serna Sierra">
    <title>Iniciar sesión - Sistema de registro institucional</title>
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
        <p>{{ config('colegio.nombre') }}</p>
    </header>

    <div class="login-contenido">
        <form class="login-caja" method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="icono-login"><span class="material-symbols-outlined">lock</span></div>
            <h2>Iniciar sesión</h2>
            <p class="subtitulo">Ingrese con su correo y contraseña institucional.</p>

            @if (session('estado'))
                <div class="alerta alerta-exito">{{ session('estado') }}</div>
            @endif

            @if ($errors->any())
                <div class="alerta alerta-error">{{ $errors->first() }}</div>
            @endif

            <div class="campo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>

            <label class="recordar">
                <input type="checkbox" name="recordar"> Recordarme
            </label>

            <button type="submit" class="btn btn-primario btn-bloque">
                <span class="material-symbols-outlined">login</span> Ingresar
            </button>
        </form>
    </div>

    <footer>
        <p>Sistema de registro institucional</p>
        <p>Versión 1.0 · {{ now()->year }}</p>
    </footer>
</body>
</html>