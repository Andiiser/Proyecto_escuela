@extends('layouts.app')

@section('titulo', 'Cursos')

@section('contenido')
    <div class="encabezado">
        <h2>Cursos</h2>
        <a href="{{ route('cursos.create') }}" class="btn btn-primario" style="width:auto">+ Crear curso</a>
    </div>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Curso</th>
                    <th>Jornada</th>
                    <th>Cupo</th>
                    <th>Matriculados {{ $anio }}</th>
                    <th>Cupos libres</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cursos as $curso)
                    <tr>
                        <td>{{ $curso->codigo }}</td>
                        <td>{{ ucfirst($curso->jornada) }}</td>
                        <td>{{ $curso->cupo }}</td>
                        <td>{{ $curso->matriculados }}</td>
                        <td>{{ max(0, $curso->cupo - $curso->matriculados) }}</td>
                        <td><a href="{{ route('cursos.edit', $curso) }}" class="btn btn-secundario btn-chico">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="vacio">No hay cursos creados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection