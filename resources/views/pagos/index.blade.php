@extends('layouts.app')

@section('titulo', 'Pagos y pensiones')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Pagos y pensiones</h2>
            <p class="subtitulo">Historial de pagos registrados. Para registrar un pago, abra la matrícula del estudiante.</p>
        </div>
        <a href="{{ route('matriculas.index') }}" class="btn btn-primario"><span class="material-symbols-outlined">add</span> Registrar nuevo pago</a>
    </div>

    <form method="GET" action="{{ route('pagos.index') }}" class="barra">
        <label class="buscador">
            <span class="material-symbols-outlined">search</span>
            <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar estudiante por nombre o documento..." aria-label="Buscar">
        </label>
        <input type="date" name="desde" value="{{ $desde }}" aria-label="Desde" title="Desde">
        <input type="date" name="hasta" value="{{ $hasta }}" aria-label="Hasta" title="Hasta">
        <select name="concepto" aria-label="Concepto">
            <option value="">Todos los conceptos</option>
            <option value="matricula" @selected($concepto === 'matricula')>Matrícula</option>
            <option value="pension" @selected($concepto === 'pension')>Pensión</option>
            <option value="otro" @selected($concepto === 'otro')>Otro</option>
        </select>
        <button type="submit" class="btn btn-secundario">Filtrar</button>
    </form>

    <div class="tarjeta-tabla">
        <div class="tabla-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Recibo</th>
                        <th>Concepto</th>
                        <th>Fecha</th>
                        <th>Método</th>
                        <th>Valor</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pagos as $pago)
                        <tr>
                            <td>
                                <div class="nombre-estudiante">{{ $pago->matricula->estudiante->nombre_completo }}</div>
                                <div class="sub-estudiante">{{ $pago->matricula->curso->codigo }} · {{ $pago->matricula->estudiante->tipo_documento }} {{ $pago->matricula->estudiante->numero_documento }}</div>
                            </td>
                            <td>{{ $pago->numero_recibo }}</td>
                            <td>{{ $pago->descripcion }}</td>
                            <td>{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                            <td>{{ ucfirst($pago->metodo_pago) }}</td>
                            <td class="nombre-estudiante">${{ number_format($pago->valor, 0, ',', '.') }}</td>
                            <td><a href="{{ route('pagos.show', $pago) }}" class="enlace">Ver recibo</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="vacio">No hay pagos en este periodo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pie-tabla">
            <span>Total recaudado en el periodo: <strong>${{ number_format($total, 0, ',', '.') }}</strong></span>
            <div class="paginacion">{{ $pagos->links('pagination::bootstrap-4') }}</div>
        </div>
    </div>
@endsection