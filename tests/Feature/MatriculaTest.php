<?php

namespace Tests\Feature;

use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Matricula;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del módulo de matrículas.
 */
class MatriculaTest extends TestCase
{
    use RefreshDatabase;

    private User $secretaria;

    protected function setUp(): void
    {
        parent::setUp();
        $this->secretaria = User::factory()->create(['rol' => 'secretaria']);
    }

    private function datos(Estudiante $estudiante, Curso $curso, array $cambios = []): array
    {
        return array_merge([
            'estudiante_id' => $estudiante->id,
            'curso_id' => $curso->id,
            'anio_lectivo' => now()->year,
            'fecha_matricula' => now()->format('Y-m-d'),
        ], $cambios);
    }

    public function test_sin_sesion_no_se_accede(): void
    {
        $this->get('/matriculas')->assertRedirect('/login');
    }

    public function test_matricula_a_un_estudiante_activo(): void
    {
        $estudiante = Estudiante::factory()->create();
        $curso = Curso::factory()->create();

        $this->actingAs($this->secretaria)
            ->post('/matriculas', $this->datos($estudiante, $curso))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $matricula = Matricula::first();
        $this->assertSame('activa', $matricula->estado);
        $this->assertSame($this->secretaria->id, $matricula->registrado_por);
    }

    public function test_no_matricula_a_un_estudiante_inactivo(): void
    {
        $estudiante = Estudiante::factory()->create(['estado' => 'inactivo']);

        $this->actingAs($this->secretaria)
            ->post('/matriculas', $this->datos($estudiante, Curso::factory()->create()))
            ->assertSessionHasErrors('estudiante_id');

        $this->assertSame(0, Matricula::count());
    }

    public function test_solo_una_matricula_por_anio(): void
    {
        $estudiante = Estudiante::factory()->create();
        Matricula::factory()->create(['estudiante_id' => $estudiante->id]);

        $this->actingAs($this->secretaria)
            ->post('/matriculas', $this->datos($estudiante, Curso::factory()->create()))
            ->assertSessionHasErrors('estudiante_id');

        $this->assertSame(1, Matricula::count());
    }

    public function test_si_la_matricula_fue_cancelada_puede_matricularse_de_nuevo_el_mismo_anio(): void
    {
        $estudiante = Estudiante::factory()->create();
        $cancelada = Matricula::factory()->create(['estudiante_id' => $estudiante->id, 'estado' => 'cancelada']);
        $otroCurso = Curso::factory()->create();

        $this->actingAs($this->secretaria)
            ->post('/matriculas', $this->datos($estudiante, $otroCurso))
            ->assertSessionHasNoErrors();

        // Se reactiva el mismo registro con el nuevo curso.
        $this->assertSame(1, Matricula::count());
        $this->assertSame('activa', $cancelada->fresh()->estado);
        $this->assertSame($otroCurso->id, $cancelada->fresh()->curso_id);
    }

    public function test_respeta_el_cupo_del_curso(): void
    {
        $curso = Curso::factory()->create(['cupo' => 2]);
        Matricula::factory()->count(2)->create(['curso_id' => $curso->id]);

        $this->actingAs($this->secretaria)
            ->post('/matriculas', $this->datos(Estudiante::factory()->create(), $curso))
            ->assertSessionHasErrors('curso_id');
    }

    public function test_una_matricula_cancelada_libera_el_cupo(): void
    {
        $curso = Curso::factory()->create(['cupo' => 1]);
        $matricula = Matricula::factory()->create(['curso_id' => $curso->id]);

        $this->actingAs($this->secretaria)
            ->patch("/matriculas/{$matricula->id}/estado", ['estado' => 'cancelada']);

        $this->assertSame('cancelada', $matricula->fresh()->estado);
        $this->assertSame(1, $curso->cuposDisponibles(now()->year));
    }

    public function test_valida_campos_obligatorios_y_fecha_futura(): void
    {
        $this->actingAs($this->secretaria)
            ->post('/matriculas', [])
            ->assertSessionHasErrors(['estudiante_id', 'curso_id', 'anio_lectivo', 'fecha_matricula']);

        $this->actingAs($this->secretaria)
            ->post('/matriculas', $this->datos(Estudiante::factory()->create(), Curso::factory()->create(),
                ['fecha_matricula' => now()->addDays(3)->format('Y-m-d')]))
            ->assertSessionHasErrors('fecha_matricula');
    }

    public function test_lista_y_filtra_matriculas(): void
    {
        $curso = Curso::factory()->create(['grado' => '9', 'grupo' => 'A']);
        Matricula::factory()->create(['curso_id' => $curso->id, 'estudiante_id' => Estudiante::factory()->create(['nombres' => 'Mariana'])]);
        Matricula::factory()->create(['estudiante_id' => Estudiante::factory()->create(['nombres' => 'Esteban'])]);

        $this->actingAs($this->secretaria)->get('/matriculas')
            ->assertOk()->assertSee('Mariana')->assertSee('Esteban');

        $this->actingAs($this->secretaria)->get("/matriculas?curso={$curso->id}")
            ->assertSee('Mariana')->assertDontSee('Esteban');

        $this->actingAs($this->secretaria)->get('/matriculas?buscar=Esteb')
            ->assertSee('Esteban')->assertDontSee('Mariana');
    }

    public function test_muestra_el_detalle_de_la_matricula(): void
    {
        $matricula = Matricula::factory()->create();

        $this->actingAs($this->secretaria)->get("/matriculas/{$matricula->id}")
            ->assertOk()
            ->assertSee($matricula->estudiante->nombres)
            ->assertSee($matricula->curso->codigo);
    }

    public function test_no_cambia_el_estado_de_una_matricula_no_activa(): void
    {
        $matricula = Matricula::factory()->create(['estado' => 'finalizada']);

        $this->actingAs($this->secretaria)
            ->patch("/matriculas/{$matricula->id}/estado", ['estado' => 'cancelada'])
            ->assertSessionHasErrors('estado');

        $this->assertSame('finalizada', $matricula->fresh()->estado);
    }
}