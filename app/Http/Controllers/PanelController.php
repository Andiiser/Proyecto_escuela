<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Matricula;
use App\Models\Pago;
use Illuminate\View\View;

/**
 * Panel principal que ve el usuario después de iniciar sesión.
 * Salida: estadísticas del año lectivo y los últimos pagos registrados.
 */
class PanelController extends Controller
{
    public function __invoke(): View
    {
        $anio = (int) now()->year;
        $pagosDelMes = Pago::whereYear('fecha_pago', $anio)->whereMonth('fecha_pago', now()->month);

        return view('panel', [
            'anio' => $anio,
            'totalEstudiantes' => Estudiante::where('estado', 'activo')->count(),
            'totalMatriculas' => Matricula::where('anio_lectivo', $anio)->where('estado', 'activa')->count(),
            'cantidadPagosMes' => (clone $pagosDelMes)->count(),
            'pagosDelMes' => (float) $pagosDelMes->sum('valor'),
            // Matrículas activas del año que aún no han pagado el valor de la matrícula.
            'sinPagoMatricula' => Matricula::where('anio_lectivo', $anio)
                ->where('estado', 'activa')
                ->whereDoesntHave('pagos', fn ($q) => $q->where('concepto', 'matricula'))
                ->count(),
            'ultimosPagos' => Pago::with('matricula.estudiante', 'matricula.curso')
                ->latest('fecha_pago')->latest('id')->take(5)->get(),
        ]);
    }
}