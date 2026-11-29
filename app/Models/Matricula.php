<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['estudiante_id', 'curso_id', 'anio_lectivo', 'fecha_matricula', 'estado', 'registrado_por'])]
class Matricula extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'fecha_matricula' => 'date',
            'anio_lectivo' => 'integer',
        ];
    }

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    /** Usuario (admin o secretaria) que registró la matrícula. */
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    /** Suma de todos los pagos hechos sobre esta matrícula. */
    public function totalPagado(): float
    {
        return (float) $this->pagos()->sum('valor');
    }
}