@extends('layouts.app')

@section('titulo', 'Matrícula')

@section('contenido')
    <div class="encabezado">
        <h2>Matrícula {{ $matricula->anio_lectivo }} - {{ $matricula->curso->nombre }}
            <span class="etiqueta etiqueta-{{ $matricula->estado }}">{{ ucfirst($matricula->estado) }}</span>
        </h2>
        <div class="acciones">
            <a href="{{ route('matriculas.index') }}" class="btn btn-secundario">Volver</a>
            @if ($matricula->estado === 'activa')
                <form method="POST" action="{{ route('matriculas.estado', $matricula) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="estado" value="finalizada">
                    <button type="submit" class="btn btn-secundario">Finalizar</button>
                </form>
                <form method="POST" action="{{ route('matriculas.estado', $matricula) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="estado" value="cancelada">
                    <button type="submit" class="btn btn-peligro">Cancelar matrícula</button>
                </form>
            @endif
        </div>
    </div>

    <div class="panel">
        <h3>Datos de la matrícula</h3>
        <div class="rejilla">
            <div class="dato"><span>Estudiante</span><strong><a href="{{ route('estudiantes.show', $matricula->estudiante) }}" style="color:var(--azul-principal)">{{ $matricula->estudiante->nombre_completo }}</a></strong></div>
            <div class="dato"><span>Documento</span><strong>{{ $matricula->estudiante->tipo_documento }} {{ $matricula->estudiante->numero_documento }}</strong></div>
            <div class="dato"><span>Acudiente</span><strong>{{ $matricula->estudiante->acudiente->nombres }} {{ $matricula->estudiante->acudiente->apellidos }}</strong></div>
            <div class="dato"><span>Curso</span><strong>{{ $matricula->curso->nombre }}</strong></div>
            <div class="dato"><span>Año lectivo</span><strong>{{ $matricula->anio_lectivo }}</strong></div>
            <div class="dato"><span>Fecha de matrícula</span><strong>{{ $matricula->fecha_matricula->format('d/m/Y') }}</strong></div>
            <div class="dato"><span>Registrada por</span><strong>{{ $matricula->registradoPor?->name ?? '—' }}</strong></div>
        </div>
    </div>

    <div class="panel">
        <h3>Pagos</h3>
        <p><strong>Total pagado:</strong> ${{ number_format($matricula->pagos->sum('valor'), 0, ',', '.') }}</p>
        @if ($matricula->pagos->isEmpty())
            <p class="vacio">Aún no hay pagos registrados para esta matrícula.</p>
        @endif
    </div>
@endsection