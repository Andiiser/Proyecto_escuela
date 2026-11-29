<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Datos iniciales: un usuario por rol y los cursos de la institución.
     * Contraseña de prueba de ambos usuarios: password (cámbiela antes de desplegar).
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@colegio.test',
            'rol' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Secretaría',
            'email' => 'secretaria@colegio.test',
            'rol' => 'secretaria',
        ]);

        foreach (['6', '7', '8', '9', '10', '11'] as $grado) {
            foreach (['A', 'B'] as $grupo) {
                Curso::create(['grado' => $grado, 'grupo' => $grupo, 'jornada' => 'mañana', 'cupo' => 40]);
            }
        }
    }
}