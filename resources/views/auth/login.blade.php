<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Sistema de registro institucional</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="login-fondo">
        <form class="login-caja" method="POST" action="{{ url('/login') }}">
            @csrf
            <h1>Iniciar sesión</h1>
            <p>Sistema de registro institucional</p>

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

            <button type="submit" class="btn btn-primario">Ingresar</button>
        </form>
    </div>
</body>
</html>