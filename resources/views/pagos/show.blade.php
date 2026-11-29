@extends('layouts.app')

@section('titulo', 'Recibo '.$pago->numero_recibo)

@section('contenido')
    <div class="encabezado no-imprimir">
        <div>
            <h2>Recibo de pago</h2>
            <p class="subtitulo">{{ $pago->matricula->estudiante->nombre_completo }} · {{ $pago->descripcion }}</p>
        </div>
        <div class="acciones">
            <a href="{{ route('matriculas.show', $pago->matricula) }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Ver matrícula</a>
            <button type="button" class="btn btn-primario" onclick="window.print()"><span class="material-symbols-outlined">print</span> Imprimir</button>
        </div>
    </div>

    <div class="panel recibo">
        <div class="recibo-encabezado">
            <div class="logo">
                <span class="material-symbols-outlined" style="color:var(--azul-principal)">school</span>
                <div>
                    <h3>{{ config('colegio.nombre') }}</h3>
                    <span class="sub-estudiante">Recibo de pago</span>
                </div>
            </div>
            <span class="recibo-numero">{{ $pago->numero_recibo }}</span>
        </div>

        <div class="rejilla">
            <div class="dato"><span>Fecha de pago</span><strong>{{ $pago->fecha_pago->format('d/m/Y') }}</strong></div>
            <div class="dato"><span>Estudiante</span><strong>{{ $pago->matricula->estudiante->nombre_completo }}</strong></div>
            <div class="dato"><span>Documento</span><strong>{{ $pago->matricula->estudiante->tipo_documento }} {{ $pago->matricula->estudiante->numero_documento }}</strong></div>
            <div class="dato"><span>Curso y año</span><strong>{{ $pago->matricula->curso->nombre }} · {{ $pago->matricula->anio_lectivo }}</strong></div>
            <div class="dato"><span>Acudiente</span><strong>{{ $pago->matricula->estudiante->acudiente->nombres }} {{ $pago->matricula->estudiante->acudiente->apellidos }}</strong></div>
            <div class="dato"><span>Método de pago</span><strong>{{ ucfirst($pago->metodo_pago) }}{{ $pago->referencia ? ' (ref. '.$pago->referencia.')' : '' }}</strong></div>
            <div class="dato"><span>Recibido por</span><strong>{{ $pago->registradoPor?->name ?? '—' }}</strong></div>
            @if ($pago->notas)
                <div class="dato"><span>Notas</span><strong>{{ $pago->notas }}</strong></div>
            @endif
        </div>

        <div class="caja-resumen" style="margin-top:20px">
            <div class="etiqueta-caja">Valor pagado</div>
            <div class="valor">${{ number_format($pago->valor, 0, ',', '.') }}</div>
            <div><strong>Concepto:</strong> {{ $pago->descripcion }}</div>
        </div>
    </div>
@endsection