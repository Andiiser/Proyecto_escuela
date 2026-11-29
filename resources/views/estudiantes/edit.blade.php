@extends('layouts.app')

@section('titulo', 'Editar estudiante')

@section('contenido')
    <div class="encabezado">
        <h2>Editar estudiante</h2>
        <a href="{{ route('estudiantes.show', $estudiante) }}" class="btn btn-secundario">Volver</a>
    </div>

    <form method="POST" action="{{ route('estudiantes.update', $estudiante) }}">
        @csrf
        @method('PUT')
        @include('estudiantes._formulario')
        <button type="submit" class="btn btn-primario" style="width:auto">Guardar cambios</button>
    </form>
@endsection