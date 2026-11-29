<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EstudianteResource;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Consulta de estudiantes desde la API.
 *
 * Entrada: texto de búsqueda (nombre o documento) y página.
 * Salida: listado paginado de estudiantes activos o la ficha de un estudiante en JSON.
 */
class EstudianteApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $estudiantes = Estudiante::with('acudiente')
            ->where('estado', 'activo')
            ->when($buscar !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('numero_documento', 'like', "%{$buscar}%")
                ->orWhere('nombres', 'like', "%{$buscar}%")
                ->orWhere('apellidos', 'like', "%{$buscar}%")))
            ->orderBy('apellidos')->orderBy('nombres')
            ->paginate(20);

        return EstudianteResource::collection($estudiantes);
    }

    public function show(Estudiante $estudiante): EstudianteResource
    {
        return new EstudianteResource($estudiante->load(['acudiente', 'matriculas.curso']));
    }
}