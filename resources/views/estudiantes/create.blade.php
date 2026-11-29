@extends('layouts.app')

@section('titulo', 'Registrar estudiante')

@section('contenido')
    <div class="encabezado">
        <h2>Registrar estudiante</h2>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-secundario">Volver</a>
    </div>

    <form method="POST" action="{{ route('estudiantes.store') }}">
        @csrf
        @include('estudiantes._formulario')
        <button type="submit" class="btn btn-primario" style="width:auto">Guardar estudiante</button>
    </form>
@endsection