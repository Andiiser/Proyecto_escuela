<?php

namespace Tests\Feature;

use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Matricula;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Pruebas de la API REST para la aplicación móvil.
 */
class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['colegio.valor_matricula' => 150000, 'colegio.valor_pension' => 120000]);
    }

    private function autenticar(string $rol = 'secretaria'): User
    {
        $usuario = User::factory()->create(['rol' => $rol]);
        Sanctum::actingAs($usuario);

        return $usuario;
    }

    public function test_login_devuelve_un_token(): void
    {
        $usuario = User::factory()->create(['email' => 'app@colegio.test', 'rol' => 'secretaria']);

        $this->postJson('/api/login', ['email' => 'app@colegio.test', 'password' => 'password', 'dispositivo' => 'Android'])
            ->assertOk()
            ->assertJsonStructure(['token', 'tipo', 'usuario' => ['id', 'nombre', 'email', 'rol']])
            ->assertJsonPath('usuario.rol', 'secretaria');

        $this->assertSame(1, $usuario->tokens()->count());
    }

    public function test_login_rechaza_credenciales_incorrectas_y_usuarios_inactivos(): void
    {
        User::factory()->create(['email' => 'app@colegio.test']);
        User::factory()->create(['email' => 'inactivo@colegio.test', 'activo' => false]);

        $this->postJson('/api/login', ['email' => 'app@colegio.test', 'password' => 'mala'])->assertStatus(401);
        $this->postJson('/api/login', ['email' => 'inactivo@colegio.test', 'password' => 'password'])->assertStatus(401);
        $this->postJson('/api/login', [])->assertStatus(422)->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_el_token_permite_consultar_y_logout_lo_revoca(): void
    {
        User::factory()->create(['email' => 'app@colegio.test']);
        $token = $this->postJson('/api/login', ['email' => 'app@colegio.test', 'password' => 'password'])->json('token');

        $this->withToken($token)->getJson('/api/usuario')->assertOk()->assertJsonPath('usuario.email', 'app@colegio.test');
        $this->withToken($token)->postJson('/api/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_sin_token_responde_401(): void
    {
        $this->getJson('/api/estudiantes')->assertStatus(401);
        $this->getJson('/api/cursos')->assertStatus(401);
    }

    public function test_lista_y_busca_estudiantes(): void
    {
        $this->autenticar();
        Estudiante::factory()->create(['nombres' => 'Valentina']);
        Estudiante::factory()->create(['nombres' => 'Sebastian']);
        Estudiante::factory()->create(['nombres' => 'Retirado', 'estado' => 'retirado']);

        $this->getJson('/api/estudiantes')->assertOk()->assertJsonCount(2, 'data');
        $this->getJson('/api/estudiantes?buscar=Valen')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nombres', 'Valentina')
            ->assertJsonStructure(['data' => [['id', 'nombre_completo', 'acudiente' => ['nombre', 'telefono']]], 'meta']);
    }

    public function test_muestra_la_ficha_de_un_estudiante_con_matriculas(): void
    {
        $this->autenticar();
        $matricula = Matricula::factory()->create();

        $this->getJson("/api/estudiantes/{$matricula->estudiante_id}")
            ->assertOk()
            ->assertJsonPath('data.matriculas.0.curso.codigo', $matricula->curso->codigo);
    }

    public function test_lista_los_cursos(): void
    {
        $this->autenticar();
        Curso::factory()->count(3)->create();

        $this->getJson('/api/cursos')->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_devuelve_el_estado_de_cuenta(): void
    {
        $this->autenticar();
        $matricula = Matricula::factory()->create();
        Pago::factory()->create(['matricula_id' => $matricula->id, 'concepto' => 'matricula', 'valor' => 150000]);

        $this->getJson("/api/matriculas/{$matricula->id}/estado-cuenta")
            ->assertOk()
            ->assertJsonPath('estado_de_cuenta.total_a_pagar', 1350000)
            ->assertJsonPath('estado_de_cuenta.matricula_pagada', true)
            ->assertJsonCount(1, 'pagos');
    }

    public function test_registra_un_pago_con_las_mismas_reglas_de_la_web(): void
    {
        $usuario = $this->autenticar();
        $matricula = Matricula::factory()->create();
        $pago = ['matricula_id' => $matricula->id, 'concepto' => 'pension', 'periodo' => 'Marzo',
            'valor' => 120000, 'fecha_pago' => now()->format('Y-m-d'), 'metodo_pago' => 'efectivo'];

        $this->postJson('/api/pagos', $pago)
            ->assertCreated()
            ->assertJsonPath('data.descripcion', 'Pensión - Marzo');
        $this->assertSame($usuario->id, Pago::first()->registrado_por);

        // El mismo mes no se puede pagar dos veces.
        $this->postJson('/api/pagos', $pago)->assertStatus(422)->assertJsonValidationErrors('periodo');
    }

    public function test_el_404_responde_en_json(): void
    {
        $this->autenticar();

        $this->getJson('/api/estudiantes/9999')->assertNotFound();
    }
}