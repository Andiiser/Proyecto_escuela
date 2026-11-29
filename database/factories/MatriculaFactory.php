<?php

namespace Database\Factories;

use App\Models\Curso;
use App\Models\Estudiante;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Matricula>
 */
class MatriculaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'estudiante_id' => Estudiante::factory(),
            'curso_id' => Curso::factory(),
            'anio_lectivo' => (int) now()->year,
            'fecha_matricula' => now()->format('Y-m-d'),
            'estado' => 'activa',
            'registrado_por' => null,
        ];
    }
}