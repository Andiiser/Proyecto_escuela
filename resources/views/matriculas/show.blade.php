@extends('layouts.app')

@section('titulo', 'Matrícula')

@section('contenido')
    <div class="encabezado">
        <div class="persona">
            <div class="avatar">{{ mb_substr($matricula->estudiante->nombres, 0, 1) }}{{ mb_substr($matricula->estudiante->apellidos, 0, 1) }}</div>
            <div>
                <h2>Matrícula {{ $matricula->anio_lectivo }} · {{ $matricula->curso->codigo }}
                    <span class="etiqueta etiqueta-{{ $matricula->estado }}">{{ ucfirst($matricula->estado) }}</span>
                </h2>
                <p class="subtitulo">{{ $matricula->estudiante->nombre_completo }} · {{ $matricula->estudiante->tipo_documento }} {{ $matricula->estudiante->numero_documento }}</p>
            </div>
        </div>
        <div class="acciones">
            <a href="{{ route('matriculas.index') }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Volver</a>
            @if ($matricula->estado === 'activa')
                <form method="POST" action="{{ route('matriculas.estado', $matricula) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="estado" value="finalizada">
                    <button type="submit" class="btn btn-secundario"><span class="material-symbols-outlined">task_alt</span> Finalizar</button>
                </form>
                <form method="POST" action="{{ route('matriculas.estado', $matricula) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="estado" value="cancelada">
                    <button type="submit" class="btn btn-peligro"><span class="material-symbols-outlined">cancel</span> Cancelar matrícula</button>
                </form>
            @endif
        </div>
    </div>

    <div class="panel">
        <h3>Datos de la matrícula</h3>
        <div class="rejilla">
            <div class="dato"><span>Estudiante</span><strong><a href="{{ route('estudiantes.show', $matricula->estudiante) }}" class="enlace">{{ $matricula->estudiante->nombre_completo }}</a></strong></div>
            <div class="dato"><span>Documento</span><strong>{{ $matricula->estudiante->tipo_documento }} {{ $matricula->estudiante->numero_documento }}</strong></div>
            <div class="dato"><span>Acudiente</span><strong>{{ $matricula->estudiante->acudiente->nombres }} {{ $matricula->estudiante->acudiente->apellidos }}</strong></div>
            <div class="dato"><span>Curso</span><strong>{{ $matricula->curso->nombre }}</strong></div>
            <div class="dato"><span>Año lectivo</span><strong>{{ $matricula->anio_lectivo }}</strong></div>
            <div class="dato"><span>Fecha de matrícula</span><strong>{{ $matricula->fecha_matricula->format('d/m/Y') }}</strong></div>
            <div class="dato"><span>Registrada por</span><strong>{{ $matricula->registradoPor?->name ?? '—' }}</strong></div>
        </div>
    </div>

    <div class="panel">
        <div class="encabezado">
            <h3>Estado de cuenta</h3>
            @if ($matricula->estado === 'activa')
                <a href="{{ route('pagos.create', ['matricula' => $matricula->id]) }}" class="btn btn-primario"><span class="material-symbols-outlined">add</span> Registrar pago</a>
            @endif
        </div>
        @include('pagos._estado_cuenta', ['cuenta' => $matricula->estadoDeCuenta()])
    </div>

    <div class="panel">
        <h3>Pagos registrados</h3>
        @if ($matricula->pagos->isEmpty())
            <p class="vacio">Aún no hay pagos registrados para esta matrícula.</p>
        @else
            <div class="tabla-scroll">
                <table>
                    <thead>
                        <tr><th>Recibo</th><th>Fecha</th><th>Concepto</th><th>Método</th><th>Valor</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($matricula->pagos->sortByDesc('fecha_pago') as $pago)
                            <tr>
                                <td>{{ $pago->numero_recibo }}</td>
                                <td>{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                                <td>{{ $pago->descripcion }}</td>
                                <td>{{ ucfirst($pago->metodo_pago) }}</td>
                                <td>${{ number_format($pago->valor, 0, ',', '.') }}</td>
                                <td><a href="{{ route('pagos.show', $pago) }}" class="enlace">Ver recibo</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection