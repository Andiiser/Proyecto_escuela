<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['grado', 'grupo', 'jornada', 'cupo'])]
class Curso extends Model
{
    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }

    /** Nombre corto del curso, por ejemplo "6°A - mañana". */
    public function getNombreAttribute(): string
    {
        return "{$this->grado}°{$this->grupo} - {$this->jornada}";
    }
}