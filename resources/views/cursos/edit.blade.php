@extends('layouts.app')

@section('titulo', 'Editar curso')

@section('contenido')
    <div class="encabezado">
        <h2>Editar curso {{ $curso->nombre }}</h2>
        <a href="{{ route('cursos.index') }}" class="btn btn-secundario">Volver</a>
    </div>

    <form method="POST" action="{{ route('cursos.update', $curso) }}">
        @csrf
        @method('PUT')
        @include('cursos._formulario')
        <button type="submit" class="btn btn-primario" style="width:auto">Guardar cambios</button>
    </form>
@endsection