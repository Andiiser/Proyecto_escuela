<?php

namespace App\Http\Controllers;

use App\Http\Requests\CursoRequest;
use App\Http\Requests\MatriculaRequest;
use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Matricula;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Módulo de matrículas: inscribe a un estudiante en un curso para un año lectivo.
 *
 * Entradas: estudiante, curso, año lectivo y fecha; filtros de búsqueda; nuevo estado.
 * Salidas: listado filtrado, detalle de la matrícula, matrícula registrada o mensaje de error.
 */
class MatriculaController extends Controller
{
    public function index(Request $request): View
    {
        $anio = (int) $request->query('anio', now()->year);
        $cursoId = $request->query('curso');
        $estado = $request->query('estado', 'activa');
        $buscar = trim((string) $request->query('buscar', ''));

        $matriculas = Matricula::with(['estudiante', 'curso'])
            ->where('anio_lectivo', $anio)
            ->when($cursoId, fn ($q) => $q->where('curso_id', $cursoId))
            ->when(in_array($estado, ['activa', 'cancelada', 'finalizada'], true), fn ($q) => $q->where('estado', $estado))
            ->when($buscar !== '', fn ($q) => $q->whereHas('estudiante', fn ($e) => $e->where(fn ($w) => $w
                ->where('numero_documento', 'like', "%{$buscar}%")
                ->orWhere('nombres', 'like', "%{$buscar}%")
                ->orWhere('apellidos', 'like', "%{$buscar}%"))))
            ->latest('fecha_matricula')
            ->paginate(15)
            ->withQueryString();

        return view('matriculas.index', [
            'matriculas' => $matriculas,
            'cursos' => $this->cursosOrdenados(),
            'anio' => $anio,
            'cursoId' => $cursoId,
            'estado' => $estado,
            'buscar' => $buscar,
        ]);
    }

    public function create(Request $request): View
    {
        $anio = (int) now()->year;

        return view('matriculas.create', [
            'anio' => $anio,
            'estudianteElegido' => $request->query('estudiante'),
            // Solo estudiantes activos que aún no tienen matrícula vigente este año.
            'estudiantes' => Estudiante::where('estado', 'activo')
                ->whereDoesntHave('matriculas', fn ($q) => $q->where('anio_lectivo', $anio)->where('estado', '!=', 'cancelada'))
                ->orderBy('apellidos')->orderBy('nombres')
                ->get(),
            'cursos' => $this->cursosOrdenados(),
        ]);
    }

    public function store(MatriculaRequest $request): RedirectResponse
    {
        // Si el estudiante tenía una matrícula cancelada ese mismo año, se reactiva con los nuevos datos
        // (la base de datos solo permite una matrícula por estudiante y año).
        $matricula = Matricula::updateOrCreate(
            [
                'estudiante_id' => $request->validated('estudiante_id'),
                'anio_lectivo' => $request->validated('anio_lectivo'),
            ],
            [
                'curso_id' => $request->validated('curso_id'),
                'fecha_matricula' => $request->validated('fecha_matricula'),
                'estado' => 'activa',
                'registrado_por' => $request->user()->id,
            ],
        );

        return redirect()->route('matriculas.show', $matricula)
            ->with('estado', 'Matrícula registrada correctamente.');
    }

    public function show(Matricula $matricula): View
    {
        $matricula->load(['estudiante.acudiente', 'curso', 'registradoPor', 'pagos']);

        return view('matriculas.show', compact('matricula'));
    }

    /** Cancela o finaliza una matrícula activa. Una matrícula cancelada libera el cupo. */
    public function cambiarEstado(Request $request, Matricula $matricula): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:cancelada,finalizada'],
        ]);

        if ($matricula->estado !== 'activa') {
            return back()->withErrors(['estado' => 'Solo se puede cambiar el estado de una matrícula activa.']);
        }

        $matricula->update($datos);

        return back()->with('estado', "La matrícula quedó {$datos['estado']}.");
    }

    private function cursosOrdenados()
    {
        return Curso::all()
            ->sortBy(fn (Curso $c) => [array_search($c->grado, CursoRequest::GRADOS), $c->jornada, $c->grupo])
            ->values();
    }
}