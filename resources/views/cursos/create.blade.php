@extends('layouts.app')

@section('titulo', 'Crear curso')

@section('contenido')
    <div class="encabezado">
        <h2>Crear curso</h2>
        <a href="{{ route('cursos.index') }}" class="btn btn-secundario">Volver</a>
    </div>

    <form method="POST" action="{{ route('cursos.store') }}">
        @csrf
        @include('cursos._formulario')
        <button type="submit" class="btn btn-primario" style="width:auto">Guardar curso</button>
    </form>
@endsection