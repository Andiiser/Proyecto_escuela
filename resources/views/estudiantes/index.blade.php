@extends('layouts.app')

@section('titulo', 'Estudiantes')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Estudiantes</h2>
            <p class="subtitulo">Consulta, busca y administra los estudiantes registrados en la institución.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('estudiantes.index') }}" class="barra">
        <label class="buscador">
            <span class="material-symbols-outlined">search</span>
            <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre o documento..." aria-label="Buscar">
        </label>
        <select name="estado" aria-label="Estado" onchange="this.form.submit()">
            <option value="activo" @selected($estado === 'activo')>Estado: Activos</option>
            <option value="inactivo" @selected($estado === 'inactivo')>Estado: Inactivos</option>
            <option value="retirado" @selected($estado === 'retirado')>Estado: Retirados</option>
            <option value="todos" @selected($estado === 'todos')>Estado: Todos</option>
        </select>
        <button type="submit" class="btn btn-secundario">Buscar</button>
        <a href="{{ route('estudiantes.create') }}" class="btn btn-primario">
            <span class="material-symbols-outlined">person_add</span> Nuevo estudiante
        </a>
    </form>

    <div class="tarjeta-tabla">
        <div class="tabla-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Documento</th>
                        <th>Grado</th>
                        <th>Acudiente</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($estudiantes as $estudiante)
                        <tr>
                            <td>
                                <div class="nombre-estudiante">{{ $estudiante->nombre_completo }}</div>
                                <div class="sub-estudiante">Registrado: {{ $estudiante->created_at?->format('d/m/Y') }}</div>
                            </td>
                            <td>{{ $estudiante->tipo_documento }} {{ $estudiante->numero_documento }}</td>
                            <td>{{ $estudiante->matriculas->first()?->curso->codigo ?? '—' }}</td>
                            <td>
                                {{ $estudiante->acudiente->nombres }} {{ $estudiante->acudiente->apellidos }}
                                <div class="sub-estudiante">{{ $estudiante->acudiente->telefono }}</div>
                            </td>
                            <td><span class="etiqueta etiqueta-{{ $estudiante->estado }}">{{ ucfirst($estudiante->estado) }}</span></td>
                            <td>
                                <div class="acciones-fila">
                                    <a href="{{ route('estudiantes.show', $estudiante) }}" class="btn-icono" title="Ver ficha" aria-label="Ver ficha">
                                        <span class="material-symbols-outlined">visibility</span></a>
                                    <a href="{{ route('estudiantes.edit', $estudiante) }}" class="btn-icono" title="Editar" aria-label="Editar">
                                        <span class="material-symbols-outlined">edit</span></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="vacio">No se encontraron estudiantes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pie-tabla">
            <span>Mostrando {{ $estudiantes->count() }} de {{ $estudiantes->total() }} estudiantes</span>
            <div class="paginacion">{{ $estudiantes->links('pagination::bootstrap-4') }}</div>
        </div>
    </div>
@endsection