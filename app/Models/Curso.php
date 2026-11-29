<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['grado', 'grupo', 'jornada', 'cupo'])]
class Curso extends Model
{
    use HasFactory;

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }

    /** Código del curso, por ejemplo "6°A" o "Transición A". */
    public function getCodigoAttribute(): string
    {
        return is_numeric($this->grado) ? "{$this->grado}°{$this->grupo}" : "{$this->grado} {$this->grupo}";
    }

    /** Nombre corto del curso, por ejemplo "6°A - mañana". */
    public function getNombreAttribute(): string
    {
        return "{$this->codigo} - {$this->jornada}";
    }

    /** Cantidad de matrículas activas del curso en un año lectivo. */
    public function matriculadosEn(int $anio): int
    {
        return $this->matriculas()->where('anio_lectivo', $anio)->where('estado', 'activa')->count();
    }

    /** Cupos que quedan libres en un año lectivo. */
    public function cuposDisponibles(int $anio): int
    {
        return max(0, $this->cupo - $this->matriculadosEn($anio));
    }
}