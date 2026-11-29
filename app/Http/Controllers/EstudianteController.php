<?php

namespace App\Http\Controllers;

use App\Http\Requests\EstudianteRequest;
use App\Models\Acudiente;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Módulo de estudiantes y acudientes.
 *
 * Entradas: datos personales del estudiante y de su acudiente (formulario), texto de búsqueda y estado.
 * Salidas: listado paginado, ficha del estudiante, registro creado o actualizado, cambio de estado.
 */
class EstudianteController extends Controller
{
    /** Listado con búsqueda por nombre o documento y filtro por estado. */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $estado = $request->query('estado', 'activo');

        $estudiantes = Estudiante::with(['acudiente', 'matriculas' => fn ($q) => $q
                ->where('anio_lectivo', now()->year)->where('estado', 'activa')->with('curso')])
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $consulta->where(function ($q) use ($buscar) {
                    $q->where('numero_documento', 'like', "%{$buscar}%")
                        ->orWhere('nombres', 'like', "%{$buscar}%")
                        ->orWhere('apellidos', 'like', "%{$buscar}%");
                });
            })
            ->when(in_array($estado, ['activo', 'inactivo', 'retirado'], true), fn ($q) => $q->where('estado', $estado))
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(15)
            ->withQueryString();

        return view('estudiantes.index', compact('estudiantes', 'buscar', 'estado'));
    }

    public function create(): View
    {
        return view('estudiantes.create', ['estudiante' => new Estudiante()]);
    }

    /** Registra el estudiante. Si el acudiente ya existe (mismo documento) se reutiliza y se actualizan sus datos. */
    public function store(EstudianteRequest $request): RedirectResponse
    {
        $estudiante = DB::transaction(function () use ($request) {
            $acudiente = $this->guardarAcudiente($request->validated('acudiente'));

            return Estudiante::create([
                ...$request->safe()->except('acudiente'),
                'acudiente_id' => $acudiente->id,
                'estado' => 'activo',
            ]);
        });

        return redirect()->route('estudiantes.show', $estudiante)
            ->with('estado', 'Estudiante registrado correctamente.');
    }

    /** Ficha del estudiante con su acudiente y sus matrículas. */
    public function show(Estudiante $estudiante): View
    {
        $estudiante->load(['acudiente', 'matriculas.curso']);

        return view('estudiantes.show', compact('estudiante'));
    }

    public function edit(Estudiante $estudiante): View
    {
        $estudiante->load('acudiente');

        return view('estudiantes.edit', compact('estudiante'));
    }

    public function update(EstudianteRequest $request, Estudiante $estudiante): RedirectResponse
    {
        DB::transaction(function () use ($request, $estudiante) {
            $acudiente = $this->guardarAcudiente($request->validated('acudiente'));

            $estudiante->update([
                ...$request->safe()->except('acudiente'),
                'acudiente_id' => $acudiente->id,
            ]);
        });

        return redirect()->route('estudiantes.show', $estudiante)
            ->with('estado', 'Datos del estudiante actualizados.');
    }

    /**
     * Cambia el estado del estudiante (activo, inactivo o retirado).
     * No se borran estudiantes para conservar el historial de matrículas y pagos.
     */
    public function cambiarEstado(Request $request, Estudiante $estudiante): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:activo,inactivo,retirado'],
        ]);

        $estudiante->update($datos);

        return back()->with('estado', "El estudiante quedó en estado {$datos['estado']}.");
    }

    /** Crea el acudiente o actualiza el existente con el mismo número de documento. */
    private function guardarAcudiente(array $datos): Acudiente
    {
        return Acudiente::updateOrCreate(
            ['numero_documento' => $datos['numero_documento']],
            $datos,
        );
    }
}