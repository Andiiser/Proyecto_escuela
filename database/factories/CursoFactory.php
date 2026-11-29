<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Curso>
 */
class CursoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'grado' => (string) fake()->numberBetween(6, 11),
            'grupo' => fake()->unique()->numerify('G###'),
            'jornada' => 'mañana',
            'cupo' => 40,
        ];
    }
}