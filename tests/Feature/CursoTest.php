<?php

namespace Tests\Feature;

use App\Models\Curso;
use App\Models\Matricula;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del módulo de cursos (solo administradores).
 */
class CursoTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['rol' => 'admin']);
    }

    public function test_admin_ve_el_listado_de_cursos(): void
    {
        Curso::factory()->create(['grado' => '7', 'grupo' => 'B']);

        $this->actingAs($this->admin)->get('/cursos')
            ->assertOk()
            ->assertSee('7°B');
    }

    public function test_secretaria_no_puede_gestionar_cursos(): void
    {
        $secretaria = User::factory()->create(['rol' => 'secretaria']);

        $this->actingAs($secretaria)->get('/cursos')->assertForbidden();
        $this->actingAs($secretaria)->post('/cursos', ['grado' => '6', 'grupo' => 'Z', 'jornada' => 'tarde', 'cupo' => 30])
            ->assertForbidden();
    }

    public function test_crea_un_curso(): void
    {
        $this->actingAs($this->admin)
            ->post('/cursos', ['grado' => '6', 'grupo' => 'c', 'jornada' => 'tarde', 'cupo' => 35])
            ->assertRedirect('/cursos')
            ->assertSessionHasNoErrors();

        // El grupo se guarda en mayúscula.
        $this->assertDatabaseHas('cursos', ['grado' => '6', 'grupo' => 'C', 'jornada' => 'tarde', 'cupo' => 35]);
    }

    public function test_no_permite_curso_repetido(): void
    {
        Curso::factory()->create(['grado' => '6', 'grupo' => 'A', 'jornada' => 'mañana']);

        $this->actingAs($this->admin)
            ->post('/cursos', ['grado' => '6', 'grupo' => 'A', 'jornada' => 'mañana', 'cupo' => 40])
            ->assertSessionHasErrors('grupo');
    }

    public function test_edita_el_cupo_de_un_curso(): void
    {
        $curso = Curso::factory()->create(['grado' => '8', 'grupo' => 'A', 'cupo' => 40]);

        $this->actingAs($this->admin)
            ->put("/cursos/{$curso->id}", ['grado' => '8', 'grupo' => 'A', 'jornada' => 'mañana', 'cupo' => 30])
            ->assertSessionHasNoErrors();

        $this->assertSame(30, $curso->fresh()->cupo);
    }

    public function test_el_cupo_no_puede_ser_menor_que_los_matriculados(): void
    {
        $curso = Curso::factory()->create(['grado' => '8', 'grupo' => 'A', 'cupo' => 40]);
        Matricula::factory()->count(3)->create(['curso_id' => $curso->id]);

        $this->actingAs($this->admin)
            ->put("/cursos/{$curso->id}", ['grado' => '8', 'grupo' => 'A', 'jornada' => 'mañana', 'cupo' => 2])
            ->assertSessionHasErrors('cupo');
    }
}