@extends('layouts.app')

@section('titulo', 'Editar curso')

@section('contenido')
    <div class="encabezado">
        <h2>Editar curso {{ $curso->codigo }}</h2>
        <a href="{{ route('cursos.index') }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Volver</a>
    </div>

    <form method="POST" action="{{ route('cursos.update', $curso) }}">
        @csrf
        @method('PUT')
        @include('cursos._formulario')
        <div class="pie-formulario">
            <a href="{{ route('cursos.index') }}" class="btn btn-secundario">Cancelar</a>
            <button type="submit" class="btn btn-primario"><span class="material-symbols-outlined">save</span> Guardar cambios</button>
        </div>
    </form>
@endsection