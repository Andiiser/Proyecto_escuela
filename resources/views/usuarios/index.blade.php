@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Usuarios del sistema</h2>
            <p class="subtitulo">Personas que pueden ingresar al sistema y su rol.</p>
        </div>
    </div>

    <div class="tarjeta-tabla">
        <div class="tabla-scroll">
            <table>
                <thead>
                    <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td class="nombre-estudiante">{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td><span class="etiqueta etiqueta-{{ $usuario->rol }}">{{ $usuario->rol === 'admin' ? 'Administrador' : 'Secretaría' }}</span></td>
                            <td><span class="etiqueta {{ $usuario->activo ? 'etiqueta-ok' : 'etiqueta-vencido' }}">{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection