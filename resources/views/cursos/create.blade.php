@extends('layouts.app')

@section('titulo', 'Crear curso')

@section('contenido')
    <div class="encabezado">
        <h2>Crear curso</h2>
        <a href="{{ route('cursos.index') }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Volver</a>
    </div>

    <form method="POST" action="{{ route('cursos.store') }}">
        @csrf

        @include('cursos._formulario')
        <div class="pie-formulario">
            <a href="{{ route('cursos.index') }}" class="btn btn-secundario">Cancelar</a>
            <button type="submit" class="btn btn-primario"><span class="material-symbols-outlined">save</span> Guardar curso</button>
        </div>
    </form>
@endsection