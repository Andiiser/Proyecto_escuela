<?php

namespace App\Http\Controllers;

use App\Http\Requests\PagoRequest;
use App\Models\Matricula;
use App\Models\Pago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Módulo de pagos: registra pagos de una matrícula y emite el recibo.
 *
 * Entradas: matrícula, concepto, mes o descripción, valor, fecha, método y referencia; filtros de búsqueda.
 * Salidas: pago registrado con su recibo, listado filtrado con total, o mensaje de la regla incumplida.
 */
class PagoController extends Controller
{
    public function index(Request $request): View
    {
        $desde = $request->query('desde', now()->startOfMonth()->format('Y-m-d'));
        $hasta = $request->query('hasta', now()->format('Y-m-d'));
        $concepto = $request->query('concepto');
        $buscar = trim((string) $request->query('buscar', ''));

        $consulta = Pago::with('matricula.estudiante', 'matricula.curso')
            ->whereDate('fecha_pago', '>=', $desde)
            ->whereDate('fecha_pago', '<=', $hasta)
            ->when(in_array($concepto, ['matricula', 'pension', 'otro'], true), fn ($q) => $q->where('concepto', $concepto))
            ->when($buscar !== '', fn ($q) => $q->whereHas('matricula.estudiante', fn ($e) => $e->where(fn ($w) => $w
                ->where('numero_documento', 'like', "%{$buscar}%")
                ->orWhere('nombres', 'like', "%{$buscar}%")
                ->orWhere('apellidos', 'like', "%{$buscar}%"))));

        $total = (float) (clone $consulta)->sum('valor');
        $pagos = $consulta->latest('fecha_pago')->latest('id')->paginate(15)->withQueryString();

        return view('pagos.index', compact('pagos', 'total', 'desde', 'hasta', 'concepto', 'buscar'));
    }

    /** Formulario de pago para una matrícula (se llega desde el detalle de la matrícula). */
    public function create(Request $request): View|RedirectResponse
    {
        $matricula = Matricula::with('estudiante', 'curso', 'pagos')->find($request->query('matricula'));

        if (! $matricula) {
            return redirect()->route('matriculas.index')
                ->withErrors(['estado' => 'Busque la matrícula del estudiante y use el botón "Registrar pago".']);
        }

        return view('pagos.create', [
            'matricula' => $matricula,
            'cuenta' => $matricula->estadoDeCuenta(),
        ]);
    }

    public function store(PagoRequest $request): RedirectResponse
    {
        $pago = Pago::create([
            ...$request->validated(),
            'periodo' => $request->validated('concepto') === 'matricula' ? null : $request->validated('periodo'),
            'registrado_por' => $request->user()->id,
        ]);

        return redirect()->route('pagos.show', $pago)
            ->with('estado', "Pago registrado. Recibo {$pago->numero_recibo}.");
    }

    /** Recibo del pago, listo para imprimir. */
    public function show(Pago $pago): View
    {
        $pago->load('matricula.estudiante.acudiente', 'matricula.curso', 'registradoPor');

        return view('pagos.show', compact('pago'));
    }
}