<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['matricula_id', 'concepto', 'periodo', 'valor', 'fecha_pago', 'metodo_pago', 'referencia', 'notas', 'registrado_por'])]
class Pago extends Model
{
    use HasFactory;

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

    /** Número de recibo con ceros a la izquierda, por ejemplo "R-000015". */
    public function getNumeroReciboAttribute(): string
    {
        return 'R-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    /** Concepto con su descripción, por ejemplo "Pensión - Febrero". */
    public function getDescripcionAttribute(): string
    {
        $concepto = ['matricula' => 'Matrícula', 'pension' => 'Pensión', 'otro' => 'Otro'][$this->concepto] ?? $this->concepto;

        return $this->periodo ? "{$concepto} - {$this->periodo}" : $concepto;
    }
}