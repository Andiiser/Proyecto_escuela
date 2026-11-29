<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['matricula_id', 'concepto', 'periodo', 'valor', 'fecha_pago', 'metodo_pago', 'referencia', 'notas', 'registrado_por'])]
class Pago extends Model
{
    protected function casts(): array
    {
        return [
            'fecha_pago' => 'date',
            'valor' => 'decimal:2',
        ];
    }

    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class);
    }

    /** Usuario (admin o secretaria) que registró el pago. */
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}