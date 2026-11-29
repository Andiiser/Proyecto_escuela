@extends('layouts.app')

@section('titulo', 'Estudiantes')

@section('contenido')
    <div class="encabezado">
        <h2>Estudiantes</h2>
        <a href="{{ route('estudiantes.create') }}" class="btn btn-primario" style="width:auto">+ Registrar estudiante</a>
    </div>

    <form method="GET" action="{{ route('estudiantes.index') }}" class="filtros">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre, apellido o documento">
        <select name="estado">
            <option value="activo" @selected($estado === 'activo')>Activos</option>
            <option value="inactivo" @selected($estado === 'inactivo')>Inactivos</option>
            <option value="retirado" @selected($estado === 'retirado')>Retirados</option>
            <option value="todos" @selected($estado === 'todos')>Todos</option>
        </select>
        <button type="submit" class="btn btn-secundario">Buscar</button>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Estudiante</th>
                    <th>Acudiente</th>
                    <th>Teléfono acudiente</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($estudiantes as $estudiante)
                    <tr>
                        <td>{{ $estudiante->tipo_documento }} {{ $estudiante->numero_documento }}</td>
                        <td>{{ $estudiante->apellidos }}, {{ $estudiante->nombres }}</td>
                        <td>{{ $estudiante->acudiente->nombres }} {{ $estudiante->acudiente->apellidos }}</td>
                        <td>{{ $estudiante->acudiente->telefono }}</td>
                        <td><span class="etiqueta etiqueta-{{ $estudiante->estado }}">{{ ucfirst($estudiante->estado) }}</span></td>
                        <td class="acciones">
                            <a href="{{ route('estudiantes.show', $estudiante) }}" class="btn btn-secundario btn-chico">Ver</a>
                            <a href="{{ route('estudiantes.edit', $estudiante) }}" class="btn btn-secundario btn-chico">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="vacio">No se encontraron estudiantes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="paginacion">{{ $estudiantes->links('pagination::bootstrap-4') }}</div>
@endsection