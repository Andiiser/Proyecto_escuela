@extends('layouts.app')

@section('titulo', 'Matrículas')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Matrículas</h2>
            <p class="subtitulo">Consulta las matrículas por año, salón y estado, o matricula a un estudiante.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('matriculas.index') }}" class="barra">
        <label class="buscador">
            <span class="material-symbols-outlined">search</span>
            <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar estudiante por nombre o documento..." aria-label="Buscar">
        </label>
        <select name="anio" aria-label="Año lectivo" onchange="this.form.submit()">
            @foreach (range(now()->year + 1, now()->year - 3) as $opcion)
                <option value="{{ $opcion }}" @selected($anio === $opcion)>Año {{ $opcion }}</option>
            @endforeach
        </select>
        <select name="curso" aria-label="Curso" onchange="this.form.submit()">
            <option value="">Todos los cursos</option>
            @foreach ($cursos as $curso)
                <option value="{{ $curso->id }}" @selected((string) $cursoId === (string) $curso->id)>{{ $curso->nombre }}</option>
            @endforeach
        </select>
        <select name="estado" aria-label="Estado" onchange="this.form.submit()">
            <option value="activa" @selected($estado === 'activa')>Estado: Activas</option>
            <option value="finalizada" @selected($estado === 'finalizada')>Estado: Finalizadas</option>
            <option value="cancelada" @selected($estado === 'cancelada')>Estado: Canceladas</option>
            <option value="todas" @selected($estado === 'todas')>Estado: Todas</option>
        </select>
        <button type="submit" class="btn btn-secundario">Buscar</button>
        <a href="{{ route('matriculas.create') }}" class="btn btn-primario"><span class="material-symbols-outlined">how_to_reg</span> Nueva matrícula</a>
    </form>

    <div class="tarjeta-tabla">
        <div class="tabla-scroll">
            <table>
                <thead>
                    <tr>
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
                            <td>
                                <div class="nombre-estudiante">{{ $matricula->estudiante->nombre_completo }}</div>
                                <div class="sub-estudiante">Matriculado: {{ $matricula->fecha_matricula->format('d/m/Y') }}</div>
                            </td>
                            <td>{{ $matricula->estudiante->tipo_documento }} {{ $matricula->estudiante->numero_documento }}</td>
                            <td>{{ $matricula->curso->nombre }}</td>
                            <td>{{ $matricula->anio_lectivo }}</td>
                            <td><span class="etiqueta etiqueta-{{ $matricula->estado }}">{{ ucfirst($matricula->estado) }}</span></td>
                            <td>
                                <div class="acciones-fila">
                                    <a href="{{ route('matriculas.show', $matricula) }}" class="btn-icono" title="Ver matrícula y estado de cuenta" aria-label="Ver matrícula">
                                        <span class="material-symbols-outlined">visibility</span></a>
                                    @if ($matricula->estado === 'activa')
                                        <a href="{{ route('pagos.create', ['matricula' => $matricula->id]) }}" class="btn-icono" title="Registrar pago" aria-label="Registrar pago">
                                            <span class="material-symbols-outlined">payments</span></a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="vacio">No se encontraron matrículas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pie-tabla">
            <span>Mostrando {{ $matriculas->count() }} de {{ $matriculas->total() }} matrículas</span>
            <div class="paginacion">{{ $matriculas->links('pagination::bootstrap-4') }}</div>
        </div>
    </div>
@endsection