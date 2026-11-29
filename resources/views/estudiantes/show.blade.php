@extends('layouts.app')

@section('titulo', $estudiante->nombre_completo)

@section('contenido')
    <div class="encabezado">
        <h2>{{ $estudiante->nombre_completo }}
            <span class="etiqueta etiqueta-{{ $estudiante->estado }}">{{ ucfirst($estudiante->estado) }}</span>
        </h2>
        <div class="acciones">
            <a href="{{ route('estudiantes.index') }}" class="btn btn-secundario">Volver</a>
            <a href="{{ route('estudiantes.edit', $estudiante) }}" class="btn btn-secundario">Editar</a>
            @if ($estudiante->estado === 'activo')
                <form method="POST" action="{{ route('estudiantes.estado', $estudiante) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="estado" value="inactivo">
                    <button type="submit" class="btn btn-peligro">Inactivar</button>
                </form>
            @else
                <form method="POST" action="{{ route('estudiantes.estado', $estudiante) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="estado" value="activo">
                    <button type="submit" class="btn btn-secundario">Activar</button>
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
            <h3 style="margin:0">Matrículas</h3>
            @if ($estudiante->estado === 'activo')
                <a href="{{ route('matriculas.create', ['estudiante' => $estudiante->id]) }}" class="btn btn-secundario btn-chico">+ Matricular</a>
            @endif
        </div>
        @forelse ($estudiante->matriculas->sortByDesc('anio_lectivo') as $matricula)
            <p><a href="{{ route('matriculas.show', $matricula) }}" style="color:var(--azul-principal)">{{ $matricula->anio_lectivo }}: {{ $matricula->curso->nombre }}</a>
                <span class="etiqueta etiqueta-{{ $matricula->estado }}">{{ ucfirst($matricula->estado) }}</span></p>
        @empty
            <p class="vacio">El estudiante aún no tiene matrículas.</p>
        @endforelse
    </div>
@endsection