<?php

namespace Database\Factories;

use App\Models\Matricula;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Pago>
 */
class PagoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'matricula_id' => Matricula::factory(),
            'concepto' => 'otro',
            'periodo' => null,
            'valor' => 20000,
            'fecha_pago' => now()->format('Y-m-d'),
            'metodo_pago' => 'efectivo',
            'referencia' => null,
            'notas' => null,
            'registrado_por' => null,
        ];
    }
}