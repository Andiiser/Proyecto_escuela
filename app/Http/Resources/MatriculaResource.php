<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Representación JSON de una matrícula para la API. */
class MatriculaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'anio_lectivo' => $this->anio_lectivo,
            'fecha_matricula' => $this->fecha_matricula->format('Y-m-d'),
            'estado' => $this->estado,
            'curso' => new CursoResource($this->whenLoaded('curso')),
        ];
    }
}