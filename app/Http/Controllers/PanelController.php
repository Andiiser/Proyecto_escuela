<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Matricula;
use App\Models\Pago;
use Illuminate\View\View;

/**
 * Panel principal que ve el usuario después de iniciar sesión.
 * Salida: resumen con totales de estudiantes, matrículas y pagos del mes.
 */
class PanelController extends Controller
{
    public function __invoke(): View
    {
        return view('panel', [
            'totalEstudiantes' => Estudiante::where('estado', 'activo')->count(),
            'totalMatriculas' => Matricula::where('anio_lectivo', now()->year)->count(),
            'pagosDelMes' => (float) Pago::whereYear('fecha_pago', now()->year)
                ->whereMonth('fecha_pago', now()->month)
                ->sum('valor'),
        ]);
    }
}