<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CursoResource;
use App\Http\Resources\EstudianteResource;
use App\Http\Resources\MatriculaResource;
use App\Http\Resources\PagoResource;
use App\Http\Requests\PagoRequest;
use App\Models\Curso;
use App\Models\Matricula;
use App\Models\Pago;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Cursos, estado de cuenta y registro de pagos desde la API.
 *
 * Entradas: id de la matrícula; datos del pago (mismas reglas que en la web).
 * Salidas: JSON con cursos, estado de cuenta con pagos, o el pago registrado (201) / errores (422).
 */
class MatriculaApiController extends Controller
{
    public function cursos(): AnonymousResourceCollection
    {
        return CursoResource::collection(Curso::orderBy('grado')->orderBy('grupo')->get());
    }

    public function estadoDeCuenta(Matricula $matricula): JsonResponse
    {
        $matricula->load(['estudiante', 'curso', 'pagos']);
        $cuenta = $matricula->estadoDeCuenta();

        return response()->json([
            'matricula' => new MatriculaResource($matricula),
            'estudiante' => new EstudianteResource($matricula->estudiante),
            'estado_de_cuenta' => [
                ...$cuenta,
                'meses_vencidos' => $matricula->mesesVencidos($cuenta),
                'estado_pago' => $matricula->estadoDePago($cuenta),
            ],
            'pagos' => PagoResource::collection($matricula->pagos->sortByDesc('fecha_pago')->values()),
        ]);
    }

    /** Registra un pago con las mismas validaciones que el formulario web (PagoRequest). */
    public function registrarPago(PagoRequest $request): JsonResponse
    {
        $pago = Pago::create([
            ...$request->validated(),
            'periodo' => $request->validated('concepto') === 'matricula' ? null : $request->validated('periodo'),
            'registrado_por' => $request->user()->id,
        ]);

        return (new PagoResource($pago))->response()->setStatusCode(201);
    }
}