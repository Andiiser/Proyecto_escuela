@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <h2>Usuarios del sistema</h2>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td><span class="etiqueta etiqueta-{{ $usuario->rol }}">{{ ucfirst($usuario->rol) }}</span></td>
                    <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection