@extends('layouts.app')

@section('titulo', 'Nueva matrícula')

@section('contenido')
    <div class="encabezado">
        <div>
            <h2>Nueva matrícula</h2>
            <p class="subtitulo">Inscriba a un estudiante activo en un curso para el año lectivo.</p>
        </div>
        <a href="{{ route('matriculas.index') }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Volver</a>
    </div>

    @if ($errors->any())
        <div class="alerta alerta-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('matriculas.store') }}">
        @csrf
        <div class="panel">
            <h3>Datos de la matrícula</h3>
            <div class="rejilla">
                <div class="campo campo-ancho">
                    <label for="estudiante_id">Estudiante</label>
                    <select id="estudiante_id" name="estudiante_id" required>
                        <option value="">Seleccione un estudiante activo sin matrícula en {{ $anio }}</option>
                        @foreach ($estudiantes as $estudiante)
                            <option value="{{ $estudiante->id }}" @selected((string) old('estudiante_id', $estudianteElegido) === (string) $estudiante->id)>
                                {{ $estudiante->apellidos }}, {{ $estudiante->nombres }} ({{ $estudiante->numero_documento }})
                            </option>
                        @endforeach
                    </select>
                    @error('estudiante_id') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="curso_id">Curso</label>
                    <select id="curso_id" name="curso_id" required>
                        <option value="">Seleccione</option>
                        @foreach ($cursos as $curso)
                            @php($libres = $curso->cuposDisponibles($anio))
                            <option value="{{ $curso->id }}" @selected((string) old('curso_id') === (string) $curso->id) @disabled($libres === 0)>
                                {{ $curso->nombre }} ({{ $libres }} cupos libres)
                            </option>
                        @endforeach
                    </select>
                    @error('curso_id') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="anio_lectivo">Año lectivo</label>
                    <input type="number" id="anio_lectivo" name="anio_lectivo" value="{{ old('anio_lectivo', $anio) }}" required>
                    @error('anio_lectivo') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="fecha_matricula">Fecha de matrícula</label>
                    <input type="date" id="fecha_matricula" name="fecha_matricula" value="{{ old('fecha_matricula', now()->format('Y-m-d')) }}" required>
                    @error('fecha_matricula') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
        <div class="pie-formulario">
            <a href="{{ route('matriculas.index') }}" class="btn btn-secundario">Cancelar</a>
            <button type="submit" class="btn btn-primario"><span class="material-symbols-outlined">how_to_reg</span> Registrar matrícula</button>
        </div>
    </form>
@endsection