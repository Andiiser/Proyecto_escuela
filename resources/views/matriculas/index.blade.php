@extends('layouts.app')

@section('titulo', 'Matrículas')

@section('contenido')
    <div class="encabezado">
        <h2>Matrículas</h2>
        <a href="{{ route('matriculas.create') }}" class="btn btn-primario" style="width:auto">+ Nueva matrícula</a>
    </div>

    <form method="GET" action="{{ route('matriculas.index') }}" class="filtros">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar estudiante por nombre o documento">
        <select name="anio">
            @foreach (range(now()->year + 1, now()->year - 3) as $opcion)
                <option value="{{ $opcion }}" @selected($anio === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>
        <select name="curso">
            <option value="">Todos los cursos</option>
            @foreach ($cursos as $curso)
                <option value="{{ $curso->id }}" @selected((string) $cursoId === (string) $curso->id)>{{ $curso->nombre }}</option>
            @endforeach
        </select>
        <select name="estado">
            <option value="activa" @selected($estado === 'activa')>Activas</option>
            <option value="finalizada" @selected($estado === 'finalizada')>Finalizadas</option>
            <option value="cancelada" @selected($estado === 'cancelada')>Canceladas</option>
            <option value="todas" @selected($estado === 'todas')>Todas</option>
        </select>
        <button type="submit" class="btn btn-secundario">Filtrar</button>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Estudiante</th>
                    <th>Documento</th>
                    <th>Curso</th>
                    <th>Año</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($matriculas as $matricula)
                    <tr>
                        <td>{{ $matricula->fecha_matricula->format('d/m/Y') }}</td>
                        <td>{{ $matricula->estudiante->apellidos }}, {{ $matricula->estudiante->nombres }}</td>
                        <td>{{ $matricula->estudiante->numero_documento }}</td>
                        <td>{{ $matricula->curso->nombre }}</td>
                        <td>{{ $matricula->anio_lectivo }}</td>
                        <td><span class="etiqueta etiqueta-{{ $matricula->estado }}">{{ ucfirst($matricula->estado) }}</span></td>
                        <td><a href="{{ route('matriculas.show', $matricula) }}" class="btn btn-secundario btn-chico">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="vacio">No se encontraron matrículas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="paginacion">{{ $matriculas->links('pagination::bootstrap-4') }}</div>
@endsection