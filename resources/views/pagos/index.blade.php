@extends('layouts.app')

@section('titulo', 'Pagos')

@section('contenido')
    <div class="encabezado">
        <h2>Pagos</h2>
    </div>

    <form method="GET" action="{{ route('pagos.index') }}" class="filtros">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar estudiante por nombre o documento">
        <input type="date" name="desde" value="{{ $desde }}" style="flex:0;min-width:auto" aria-label="Desde">
        <input type="date" name="hasta" value="{{ $hasta }}" style="flex:0;min-width:auto" aria-label="Hasta">
        <select name="concepto">
            <option value="">Todos los conceptos</option>
            <option value="matricula" @selected($concepto === 'matricula')>Matrícula</option>
            <option value="pension" @selected($concepto === 'pension')>Pensión</option>
            <option value="otro" @selected($concepto === 'otro')>Otro</option>
        </select>
        <button type="submit" class="btn btn-secundario">Filtrar</button>
    </form>

    <p><strong>Total recaudado en el periodo:</strong> ${{ number_format($total, 0, ',', '.') }}</p>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Recibo</th>
                    <th>Fecha</th>
                    <th>Estudiante</th>
                    <th>Curso</th>
                    <th>Concepto</th>
                    <th>Método</th>
                    <th>Valor</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pagos as $pago)
                    <tr>
                        <td>{{ $pago->numero_recibo }}</td>
                        <td>{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                        <td>{{ $pago->matricula->estudiante->apellidos }}, {{ $pago->matricula->estudiante->nombres }}</td>
                        <td>{{ $pago->matricula->curso->codigo }}</td>
                        <td>{{ $pago->descripcion }}</td>
                        <td>{{ ucfirst($pago->metodo_pago) }}</td>
                        <td>${{ number_format($pago->valor, 0, ',', '.') }}</td>
                        <td><a href="{{ route('pagos.show', $pago) }}" class="btn btn-secundario btn-chico">Recibo</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="vacio">No hay pagos en este periodo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="paginacion">{{ $pagos->links('pagination::bootstrap-4') }}</div>
@endsection