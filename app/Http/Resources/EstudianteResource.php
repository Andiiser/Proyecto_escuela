<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Representación JSON de un estudiante (con su acudiente y matrículas si están cargados). */
class EstudianteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipo_documento' => $this->tipo_documento,
            'numero_documento' => $this->numero_documento,
            'nombres' => $this->nombres,
            'apellidos' => $this->apellidos,
            'nombre_completo' => $this->nombre_completo,
            'fecha_nacimiento' => $this->fecha_nacimiento->format('Y-m-d'),
            'genero' => $this->genero,
            'eps' => $this->eps,
            'estado' => $this->estado,
            'acudiente' => $this->whenLoaded('acudiente', fn () => [
                'nombre' => $this->acudiente->nombres.' '.$this->acudiente->apellidos,
                'parentesco' => $this->acudiente->parentesco,
                'telefono' => $this->acudiente->telefono,
                'email' => $this->acudiente->email,
            ]),
            'matriculas' => MatriculaResource::collection($this->whenLoaded('matriculas')),
        ];
    }
}