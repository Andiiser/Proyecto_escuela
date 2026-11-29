@extends('layouts.app')

@section('titulo', 'Cursos')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Cursos y salones</h2>
            <p class="subtitulo">Grados, grupos y jornadas de la institución con sus cupos del año {{ $anio }}.</p>
        </div>
        <a href="{{ route('cursos.create') }}" class="btn btn-primario"><span class="material-symbols-outlined">add</span> Crear curso</a>
    </div>

    <div class="tarjeta-tabla">
        <div class="tabla-scroll">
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
                        @php($libres = max(0, $curso->cupo - $curso->matriculados))
                        <tr>
                            <td class="nombre-estudiante">{{ $curso->codigo }}</td>
                            <td>{{ ucfirst($curso->jornada) }}</td>
                            <td>{{ $curso->cupo }}</td>
                            <td>{{ $curso->matriculados }}</td>
                            <td><span class="etiqueta {{ $libres === 0 ? 'etiqueta-vencido' : ($libres <= 5 ? 'etiqueta-pendiente' : 'etiqueta-ok') }}">{{ $libres }}</span></td>
                            <td>
                                <div class="acciones-fila">
                                    <a href="{{ route('matriculas.index', ['curso' => $curso->id]) }}" class="btn-icono" title="Ver listado del salón" aria-label="Ver listado del salón">
                                        <span class="material-symbols-outlined">list</span></a>
                                    <a href="{{ route('cursos.edit', $curso) }}" class="btn-icono" title="Editar" aria-label="Editar">
                                        <span class="material-symbols-outlined">edit</span></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="vacio">No hay cursos creados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection