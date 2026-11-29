<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Representación JSON de un pago para la API. */
class PagoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'recibo' => $this->numero_recibo,
            'matricula_id' => $this->matricula_id,
            'concepto' => $this->concepto,
            'periodo' => $this->periodo,
            'descripcion' => $this->descripcion,
            'valor' => (float) $this->valor,
            'fecha_pago' => $this->fecha_pago->format('Y-m-d'),
            'metodo_pago' => $this->metodo_pago,
            'referencia' => $this->referencia,
        ];
    }
}