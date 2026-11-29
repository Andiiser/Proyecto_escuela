@extends('layouts.app')

@section('titulo', 'Recibo '.$pago->numero_recibo)

@section('contenido')
    <div class="encabezado no-imprimir">
        <h2>Recibo de pago</h2>
        <div class="acciones">
            <a href="{{ route('matriculas.show', $pago->matricula) }}" class="btn btn-secundario">Ver matrícula</a>
            <button type="button" class="btn btn-primario" style="width:auto" onclick="window.print()">Imprimir</button>
        </div>
    </div>

    <div class="panel recibo">
        <div class="encabezado">
            <div>
                <h3 style="margin:0">{{ config('colegio.nombre') }}</h3>
                <span style="color:var(--gris-texto);font-size:14px">Recibo de pago</span>
            </div>
            <strong style="font-size:20px">{{ $pago->numero_recibo }}</strong>
        </div>
        <div class="rejilla">
            <div class="dato"><span>Fecha de pago</span><strong>{{ $pago->fecha_pago->format('d/m/Y') }}</strong></div>
            <div class="dato"><span>Estudiante</span><strong>{{ $pago->matricula->estudiante->nombre_completo }}</strong></div>
            <div class="dato"><span>Documento</span><strong>{{ $pago->matricula->estudiante->tipo_documento }} {{ $pago->matricula->estudiante->numero_documento }}</strong></div>
            <div class="dato"><span>Curso y año</span><strong>{{ $pago->matricula->curso->nombre }} · {{ $pago->matricula->anio_lectivo }}</strong></div>
            <div class="dato"><span>Acudiente</span><strong>{{ $pago->matricula->estudiante->acudiente->nombres }} {{ $pago->matricula->estudiante->acudiente->apellidos }}</strong></div>
            <div class="dato"><span>Concepto</span><strong>{{ $pago->descripcion }}</strong></div>
            <div class="dato"><span>Método de pago</span><strong>{{ ucfirst($pago->metodo_pago) }}{{ $pago->referencia ? ' (ref. '.$pago->referencia.')' : '' }}</strong></div>
            <div class="dato"><span>Recibido por</span><strong>{{ $pago->registradoPor?->name ?? '—' }}</strong></div>
            <div class="dato"><span>Valor pagado</span><strong style="font-size:22px;color:var(--azul-principal)">${{ number_format($pago->valor, 0, ',', '.') }}</strong></div>
            @if ($pago->notas)
                <div class="dato campo-ancho"><span>Notas</span><strong>{{ $pago->notas }}</strong></div>
            @endif
        </div>
    </div>
@endsection