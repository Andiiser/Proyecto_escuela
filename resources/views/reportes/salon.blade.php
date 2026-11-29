@extends('layouts.app')

@section('titulo', 'Listado por salón')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Listados por salón</h2>
            <p class="subtitulo">Estudiantes matriculados en un salón con su estado de pagos del año lectivo.</p>
        </div>
        @if ($curso)
            <a href="{{ route('reportes.salon', ['anio' => $anio, 'curso' => $curso->id, 'formato' => 'csv']) }}" class="btn btn-primario">
                <span class="material-symbols-outlined">download</span> Exportar a Excel (CSV)</a>
        @endif
    </div>

    <form method="GET" action="{{ route('reportes.salon') }}" class="barra">
        <select name="curso" aria-label="Salón" onchange="this.form.submit()">
            @foreach ($cursos as $opcion)
                <option value="{{ $opcion->id }}" @selected($curso?->id === $opcion->id)>Salón {{ $opcion->nombre }}</option>
            @endforeach
        </select>
        <select name="anio" aria-label="Año lectivo" onchange="this.form.submit()">
            @foreach (range(now()->year + 1, now()->year - 3) as $opcion)
                <option value="{{ $opcion }}" @selected($anio === $opcion)>Año {{ $opcion }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secundario">Ver listado</button>
    </form>

    @if (! $curso)
        <div class="panel"><p class="vacio">No hay cursos creados.</p></div>
    @else
        <section>
            <div class="estadisticas">
                <div class="tarjeta">
                    <span class="material-symbols-outlined">groups</span>
                    <h3>{{ $resumen['estudiantes'] }}</h3>
                    <p>Estudiantes en {{ $curso->codigo }}</p>
                    <small>Cupo: {{ $curso->cupo }}</small>
                </div>
                <div class="tarjeta tarjeta-verde">
                    <span class="material-symbols-outlined">task_alt</span>
                    <h3>{{ $resumen['al_dia'] }}</h3>
                    <p>Pagos al día</p>
                    <small>Recaudado: ${{ number_format($resumen['recaudado'], 0, ',', '.') }}</small>
                </div>
                <div class="tarjeta tarjeta-naranja">
                    <span class="material-symbols-outlined">schedule</span>
                    <h3>{{ $resumen['pendientes'] }}</h3>
                    <p>Pagos pendientes</p>
                    <small>Un mes o la matrícula sin pagar</small>
                </div>
                <div class="tarjeta tarjeta-roja">
                    <span class="material-symbols-outlined">warning</span>
                    <h3>{{ $resumen['vencidos'] }}</h3>
                    <p>Pagos vencidos</p>
                    <small>Saldo del salón: ${{ number_format($resumen['saldo'], 0, ',', '.') }}</small>
                </div>
            </div>
        </section>

        <h2 class="titulo-seccion">Salón {{ $curso->nombre }} · {{ $anio }}</h2>
        <div class="tarjeta-tabla">
            <div class="tabla-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Acudiente</th>
                            <th>Matrícula</th>
                            <th>Pensiones</th>
                            <th>Último pago</th>
                            <th>Saldo</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($filas as $fila)
                            <tr>
                                <td>
                                    <div class="nombre-estudiante">{{ $fila['estudiante']->apellidos }}, {{ $fila['estudiante']->nombres }}</div>
                                    <div class="sub-estudiante">{{ $fila['estudiante']->tipo_documento }} {{ $fila['estudiante']->numero_documento }}</div>
                                </td>
                                <td>
                                    {{ $fila['estudiante']->acudiente->nombres }} {{ $fila['estudiante']->acudiente->apellidos }}
                                    <div class="sub-estudiante">{{ $fila['estudiante']->acudiente->telefono }}</div>
                                </td>
                                <td><span class="etiqueta {{ $fila['matricula_pagada'] ? 'etiqueta-ok' : 'etiqueta-pendiente' }}">{{ $fila['matricula_pagada'] ? 'Pagada' : 'Pendiente' }}</span></td>
                                <td>
                                    {{ $fila['pensiones_pagadas'] }} de {{ count(config('colegio.meses_pension')) }}
                                    @if ($fila['meses_vencidos'])
                                        @php($vencidas = count($fila['meses_vencidos']))
                                        <div class="sub-estudiante" title="{{ implode(', ', $fila['meses_vencidos']) }}">
                                            {{ $vencidas === 1 ? 'Vencida: '.$fila['meses_vencidos'][0] : $vencidas.' vencidas (desde '.$fila['meses_vencidos'][0].')' }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if ($fila['ultimo_pago'])
                                        {{ $fila['ultimo_pago']->descripcion }}
                                        <div class="sub-estudiante">{{ $fila['ultimo_pago']->fecha_pago->format('d/m/Y') }}</div>
                                    @else
                                        <span class="sub-estudiante">Sin pagos</span>
                                    @endif
                                </td>
                                <td class="nombre-estudiante">${{ number_format($fila['saldo'], 0, ',', '.') }}</td>
                                <td>
                                    @php($textos = ['al_dia' => ['ok', 'Al día'], 'pendiente' => ['pendiente', 'Pendiente'], 'vencido' => ['vencido', 'Vencido']])
                                    <span class="etiqueta etiqueta-{{ $textos[$fila['estado']][0] }}">{{ $textos[$fila['estado']][1] }}</span>
                                </td>
                                <td><a href="{{ route('pagos.create', ['matricula' => $fila['matricula']->id]) }}" class="enlace">Registrar pago</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="vacio">No hay estudiantes matriculados en este salón para {{ $anio }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection