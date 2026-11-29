<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tipo_documento', 'numero_documento', 'nombres', 'apellidos', 'parentesco', 'telefono', 'email', 'direccion'])]
class Acudiente extends Model
{
    use HasFactory;

    /** Estudiantes a cargo de este acudiente. */
    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class);
    }
}