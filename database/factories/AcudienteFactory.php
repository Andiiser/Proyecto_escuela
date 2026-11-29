<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Acudiente>
 */
class AcudienteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tipo_documento' => 'CC',
            'numero_documento' => (string) fake()->unique()->numberBetween(10000000, 1999999999),
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName(),
            'parentesco' => fake()->randomElement(['Madre', 'Padre', 'Abuelo(a)', 'Tío(a)']),
            'telefono' => '3'.fake()->numerify('#########'),
            'email' => fake()->safeEmail(),
            'direccion' => fake()->streetAddress(),
        ];
    }
}