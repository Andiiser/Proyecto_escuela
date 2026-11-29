<?php

namespace Tests\Feature;

use App\Models\Acudiente;
use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del módulo de estudiantes y acudientes.
 */
class EstudianteTest extends TestCase
{
    use RefreshDatabase;

    private User $secretaria;

    protected function setUp(): void
    {
        parent::setUp();
        $this->secretaria = User::factory()->create(['rol' => 'secretaria']);
    }

    /** Datos válidos de un formulario completo. */
    private function datosValidos(array $cambios = []): array
    {
        return array_replace_recursive([
            'tipo_documento' => 'TI',
            'numero_documento' => '1082456789',
            'nombres' => 'Laura Sofía',
            'apellidos' => 'Gómez Pérez',
            'fecha_nacimiento' => '2012-05-14',
            'genero' => 'F',
            'direccion' => 'Calle 10 # 5-20',
            'telefono' => '3001112233',
            'eps' => 'Sanitas',
            'observaciones' => 'Alergia al maní',
            'acudiente' => [
                'tipo_documento' => 'CC',
                'numero_documento' => '57123456',
                'nombres' => 'Marta',
                'apellidos' => 'Pérez',
                'parentesco' => 'Madre',
                'telefono' => '3109876543',
                'email' => 'marta@correo.com',
                'direccion' => 'Calle 10 # 5-20',
            ],
        ], $cambios);
    }

    public function test_sin_sesion_no_se_accede_al_modulo(): void
    {
        $this->get('/estudiantes')->assertRedirect('/login');
    }

    public function test_lista_los_estudiantes(): void
    {
        $estudiante = Estudiante::factory()->create(['nombres' => 'Carlos']);

        $this->actingAs($this->secretaria)
            ->get('/estudiantes')
            ->assertOk()
            ->assertSee('Carlos')
            ->assertSee($estudiante->numero_documento);
    }

    public function test_busca_por_documento_o_nombre(): void
    {
        Estudiante::factory()->create(['nombres' => 'Carlos', 'numero_documento' => '111']);
        Estudiante::factory()->create(['nombres' => 'Valentina', 'numero_documento' => '222']);

        $this->actingAs($this->secretaria)->get('/estudiantes?buscar=Valen')
            ->assertSee('Valentina')->assertDontSee('Carlos');

        $this->actingAs($this->secretaria)->get('/estudiantes?buscar=111')
            ->assertSee('Carlos')->assertDontSee('Valentina');
    }

    public function test_registra_estudiante_con_su_acudiente(): void
    {
        $this->actingAs($this->secretaria)
            ->post('/estudiantes', $this->datosValidos())
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $estudiante = Estudiante::where('numero_documento', '1082456789')->first();

        $this->assertNotNull($estudiante);
        $this->assertSame('activo', $estudiante->estado);
        $this->assertSame('57123456', $estudiante->acudiente->numero_documento);
    }

    public function test_reutiliza_el_acudiente_si_ya_existe(): void
    {
        $acudiente = Acudiente::factory()->create(['numero_documento' => '57123456']);

        $this->actingAs($this->secretaria)->post('/estudiantes', $this->datosValidos());

        $this->assertSame(1, Acudiente::count());
        $this->assertSame($acudiente->id, Estudiante::first()->acudiente_id);
    }

    public function test_valida_campos_obligatorios(): void
    {
        $this->actingAs($this->secretaria)
            ->post('/estudiantes', [])
            ->assertSessionHasErrors(['tipo_documento', 'numero_documento', 'nombres', 'apellidos',
                'fecha_nacimiento', 'genero', 'acudiente.numero_documento', 'acudiente.telefono']);

        $this->assertSame(0, Estudiante::count());
    }

    public function test_no_permite_documento_repetido(): void
    {
        Estudiante::factory()->create(['numero_documento' => '1082456789']);

        $this->actingAs($this->secretaria)
            ->post('/estudiantes', $this->datosValidos())
            ->assertSessionHasErrors('numero_documento');
    }

    public function test_no_permite_fecha_de_nacimiento_futura(): void
    {
        $this->actingAs($this->secretaria)
            ->post('/estudiantes', $this->datosValidos(['fecha_nacimiento' => now()->addDay()->format('Y-m-d')]))
            ->assertSessionHasErrors('fecha_nacimiento');
    }

    public function test_muestra_la_ficha_del_estudiante(): void
    {
        $estudiante = Estudiante::factory()->create();

        $this->actingAs($this->secretaria)
            ->get("/estudiantes/{$estudiante->id}")
            ->assertOk()
            ->assertSee($estudiante->nombres)
            ->assertSee($estudiante->acudiente->nombres);
    }

    public function test_edita_un_estudiante(): void
    {
        $estudiante = Estudiante::factory()->create(['numero_documento' => '1082456789']);

        $this->actingAs($this->secretaria)
            ->put("/estudiantes/{$estudiante->id}", $this->datosValidos(['nombres' => 'Laura Editada']))
            ->assertRedirect("/estudiantes/{$estudiante->id}")
            ->assertSessionHasNoErrors();

        $this->assertSame('Laura Editada', $estudiante->fresh()->nombres);
    }

    public function test_inactiva_y_reactiva_un_estudiante(): void
    {
        $estudiante = Estudiante::factory()->create();

        $this->actingAs($this->secretaria)
            ->patch("/estudiantes/{$estudiante->id}/estado", ['estado' => 'inactivo']);
        $this->assertSame('inactivo', $estudiante->fresh()->estado);

        $this->actingAs($this->secretaria)
            ->patch("/estudiantes/{$estudiante->id}/estado", ['estado' => 'activo']);
        $this->assertSame('activo', $estudiante->fresh()->estado);
    }

    public function test_rechaza_un_estado_no_valido(): void
    {
        $estudiante = Estudiante::factory()->create();

        $this->actingAs($this->secretaria)
            ->patch("/estudiantes/{$estudiante->id}/estado", ['estado' => 'borrado'])
            ->assertSessionHasErrors('estado');

        $this->assertSame('activo', $estudiante->fresh()->estado);
    }

    public function test_los_inactivos_no_aparecen_en_el_listado_por_defecto(): void
    {
        Estudiante::factory()->create(['nombres' => 'Activo']);
        Estudiante::factory()->create(['nombres' => 'Dormido', 'estado' => 'inactivo']);

        $this->actingAs($this->secretaria)->get('/estudiantes')
            ->assertSee('Activo')->assertDontSee('Dormido');

        $this->actingAs($this->secretaria)->get('/estudiantes?estado=inactivo')
            ->assertSee('Dormido');
    }
}