@extends('layouts.app')

@section('titulo', 'Editar estudiante')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Editar estudiante</h2>
            <p class="subtitulo">{{ $estudiante->nombre_completo }}</p>
        </div>
        <a href="{{ route('estudiantes.show', $estudiante) }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Volver</a>
    </div>

    <form method="POST" action="{{ route('estudiantes.update', $estudiante) }}">
        @csrf
        @method('PUT')
        @include('estudiantes._formulario')
        <div class="pie-formulario">
            <a href="{{ route('estudiantes.show', $estudiante) }}" class="btn btn-secundario">Cancelar</a>
            <button type="submit" class="btn btn-primario"><span class="material-symbols-outlined">save</span> Guardar cambios</button>
        </div>
    </form>
@endsection