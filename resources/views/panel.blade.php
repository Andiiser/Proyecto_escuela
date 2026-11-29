@extends('layouts.app')

@section('titulo', 'Panel principal')

@section('contenido')
    <h2>Panel principal</h2>
    <p class="subtitulo">Bienvenido(a), {{ auth()->user()->name }} - año lectivo {{ $anio }}</p>

    <section>
        <h2 class="titulo-seccion">Accesos rápidos</h2>
        <div class="acceso-rapido">
            <a class="acceso" href="{{ route('estudiantes.create') }}">
                <span class="material-symbols-outlined">person_add</span>
                <p>Nuevo estudiante</p>
            </a>
            <a class="acceso" href="{{ route('matriculas.create') }}">
                <span class="material-symbols-outlined">how_to_reg</span>
                <p>Nueva matrícula</p>
            </a>
            <a class="acceso" href="{{ route('matriculas.index') }}">
                <span class="material-symbols-outlined">payments</span>
                <p>Registrar pago</p>
            </a>
            <a class="acceso" href="{{ route('reportes.salon') }}">
                <span class="material-symbols-outlined">bar_chart</span>
                <p>Generar reporte</p>
            </a>
        </div>
    </section>

    <section>
        <h2 class="titulo-seccion">Estadísticas</h2>
        <div class="estadisticas">
            <div class="tarjeta">
                <span class="material-symbols-outlined">groups</span>
                <h3>{{ $totalEstudiantes }}</h3>
                <p>Estudiantes activos</p>
            </div>
            <div class="tarjeta tarjeta-verde">
                <span class="material-symbols-outlined">how_to_reg</span>
                <h3>{{ $totalMatriculas }}</h3>
                <p>Matrículas {{ $anio }}</p>
            </div>
            <div class="tarjeta tarjeta-naranja">
                <span class="material-symbols-outlined">payments</span>
                <h3>${{ number_format($pagosDelMes, 0, ',', '.') }}</h3>
                <p>Recaudado este mes</p>
                <small>{{ $cantidadPagosMes }} pagos registrados</small>
            </div>
            <div class="tarjeta tarjeta-roja">
                <span class="material-symbols-outlined">warning</span>
                <h3>{{ $sinPagoMatricula }}</h3>
                <p>Matrículas sin pagar</p>
                <small>Requieren atención</small>
            </div>
        </div>
    </section>

    <section>
        <h2 class="titulo-seccion">Últimos pagos registrados</h2>
        <div class="tarjeta-tabla">
            <div class="tabla-scroll">
                <table>
                    <thead>
                        <tr><th>Estudiante</th><th>Grado</th><th>Concepto</th><th>Valor</th><th>Fecha</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($ultimosPagos as $pago)
                            <tr>
                                <td>{{ $pago->matricula->estudiante->nombre_completo }}</td>
                                <td>{{ $pago->matricula->curso->codigo }}</td>
                                <td>{{ $pago->descripcion }}</td>
                                <td>${{ number_format($pago->valor, 0, ',', '.') }}</td>
                                <td>{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="vacio">Aún no hay pagos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection