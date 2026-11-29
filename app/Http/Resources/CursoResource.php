<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Representación JSON de un curso para la API. */
class CursoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo,
            'grado' => $this->grado,
            'grupo' => $this->grupo,
            'jornada' => $this->jornada,
            'cupo' => $this->cupo,
            'cupos_disponibles' => $this->cuposDisponibles((int) now()->year),
        ];
    }
}