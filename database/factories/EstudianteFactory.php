<?php

namespace Database\Factories;

use App\Models\Acudiente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Estudiante>
 */
class EstudianteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tipo_documento' => 'TI',
            'numero_documento' => (string) fake()->unique()->numberBetween(1000000000, 1199999999),
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName(),
            'fecha_nacimiento' => fake()->dateTimeBetween('-17 years', '-10 years')->format('Y-m-d'),
            'genero' => fake()->randomElement(['F', 'M']),
            'direccion' => fake()->streetAddress(),
            'telefono' => null,
            'eps' => fake()->randomElement(['Sanitas', 'Nueva EPS', 'Salud Total', 'Coosalud']),
            'observaciones' => null,
            'estado' => 'activo',
            'acudiente_id' => Acudiente::factory(),
        ];
    }
}