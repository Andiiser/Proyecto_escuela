@extends('layouts.app')

@section('titulo', 'Registrar estudiante')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Registrar estudiante</h2>
            <p class="subtitulo">Complete los datos del estudiante y de su acudiente.</p>
        </div>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Volver</a>
    </div>

    <form method="POST" action="{{ route('estudiantes.store') }}">
        @csrf
        @include('estudiantes._formulario')
        <div class="pie-formulario">
            <a href="{{ route('estudiantes.index') }}" class="btn btn-secundario">Cancelar</a>
            <button type="submit" class="btn btn-primario"><span class="material-symbols-outlined">save</span> Guardar estudiante</button>
        </div>
    </form>
@endsection