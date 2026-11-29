@extends('layouts.app')

@section('titulo', $estudiante->nombre_completo)

@section('contenido')
    <div class="encabezado">
        <div class="persona">
            <div class="avatar">{{ mb_substr($estudiante->nombres, 0, 1) }}{{ mb_substr($estudiante->apellidos, 0, 1) }}</div>
            <div>
                <h2>{{ $estudiante->nombre_completo }}
                    <span class="etiqueta etiqueta-{{ $estudiante->estado }}">{{ ucfirst($estudiante->estado) }}</span>
                </h2>
                <p class="subtitulo">{{ $estudiante->tipo_documento }} {{ $estudiante->numero_documento }} · Acudiente: {{ $estudiante->acudiente->nombres }} {{ $estudiante->acudiente->apellidos }}</p>
            </div>
        </div>
        <div class="acciones">
            <a href="{{ route('estudiantes.index') }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Volver</a>
            <a href="{{ route('estudiantes.edit', $estudiante) }}" class="btn btn-secundario"><span class="material-symbols-outlined">edit</span> Editar</a>
            @if ($estudiante->estado === 'activo')
                <form method="POST" action="{{ route('estudiantes.estado', $estudiante) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="estado" value="inactivo">
                    <button type="submit" class="btn btn-peligro"><span class="material-symbols-outlined">person_off</span> Inactivar</button>
                </form>
            @else
                <form method="POST" action="{{ route('estudiantes.estado', $estudiante) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="estado" value="activo">
                    <button type="submit" class="btn btn-secundario"><span class="material-symbols-outlined">person_check</span> Activar</button>
                </form>
            @endif
        </div>
    </div>

    <div class="panel">
        <h3>Datos del estudiante</h3>
        <div class="rejilla">
            <div class="dato"><span>Documento</span><strong>{{ $estudiante->tipo_documento }} {{ $estudiante->numero_documento }}</strong></div>
            <div class="dato"><span>Fecha de nacimiento</span><strong>{{ $estudiante->fecha_nacimiento->format('d/m/Y') }} ({{ $estudiante->fecha_nacimiento->age }} años)</strong></div>
            <div class="dato"><span>Género</span><strong>{{ ['F' => 'Femenino', 'M' => 'Masculino', 'O' => 'Otro'][$estudiante->genero] }}</strong></div>
            <div class="dato"><span>EPS</span><strong>{{ $estudiante->eps ?: '—' }}</strong></div>
            <div class="dato"><span>Dirección</span><strong>{{ $estudiante->direccion ?: '—' }}</strong></div>
            <div class="dato"><span>Teléfono</span><strong>{{ $estudiante->telefono ?: '—' }}</strong></div>
            <div class="dato campo-ancho"><span>Observaciones</span><strong>{{ $estudiante->observaciones ?: '—' }}</strong></div>
        </div>
    </div>

    <div class="panel">
        <h3>Acudiente</h3>
        <div class="rejilla">
            <div class="dato"><span>Nombre</span><strong>{{ $estudiante->acudiente->nombres }} {{ $estudiante->acudiente->apellidos }}</strong></div>
            <div class="dato"><span>Documento</span><strong>{{ $estudiante->acudiente->tipo_documento }} {{ $estudiante->acudiente->numero_documento }}</strong></div>
            <div class="dato"><span>Parentesco</span><strong>{{ $estudiante->acudiente->parentesco }}</strong></div>
            <div class="dato"><span>Teléfono</span><strong>{{ $estudiante->acudiente->telefono }}</strong></div>
            <div class="dato"><span>Correo</span><strong>{{ $estudiante->acudiente->email ?: '—' }}</strong></div>
            <div class="dato"><span>Dirección</span><strong>{{ $estudiante->acudiente->direccion ?: '—' }}</strong></div>
        </div>
    </div>

    <div class="panel">
        <div class="encabezado">
            <h3>Matrículas</h3>
            @if ($estudiante->estado === 'activo')
                <a href="{{ route('matriculas.create', ['estudiante' => $estudiante->id]) }}" class="btn btn-primario">
                    <span class="material-symbols-outlined">how_to_reg</span> Matricular</a>
            @endif
        </div>
        @if ($estudiante->matriculas->isEmpty())
            <p class="vacio">El estudiante aún no tiene matrículas.</p>
        @else
            <div class="tabla-scroll">
                <table>
                    <thead><tr><th>Año</th><th>Curso</th><th>Fecha</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($estudiante->matriculas->sortByDesc('anio_lectivo') as $matricula)
                            <tr>
                                <td>{{ $matricula->anio_lectivo }}</td>
                                <td>{{ $matricula->curso->nombre }}</td>
                                <td>{{ $matricula->fecha_matricula->format('d/m/Y') }}</td>
                                <td><span class="etiqueta etiqueta-{{ $matricula->estado }}">{{ ucfirst($matricula->estado) }}</span></td>
                                <td><a href="{{ route('matriculas.show', $matricula) }}" class="enlace">Ver matrícula</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection