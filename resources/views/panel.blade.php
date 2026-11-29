@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <h2>Bienvenido(a), {{ auth()->user()->name }}</h2>

    <div class="tarjetas">
        <div class="tarjeta">
            <span>Estudiantes activos</span>
            <strong>{{ $totalEstudiantes }}</strong>
        </div>
        <div class="tarjeta">
            <span>Matrículas {{ now()->year }}</span>
            <strong>{{ $totalMatriculas }}</strong>
        </div>
        <div class="tarjeta">
            <span>Pagos recibidos este mes</span>
            <strong>${{ number_format($pagosDelMes, 0, ',', '.') }}</strong>
        </div>
    </div>
@endsection