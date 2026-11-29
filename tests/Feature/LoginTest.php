<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del módulo de autenticación (login, logout y permisos por rol).
 */
class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_muestra_el_formulario_de_login(): void
    {
        $this->get('/login')->assertOk()->assertSee('Iniciar sesión');
    }

    public function test_un_visitante_sin_sesion_es_enviado_al_login(): void
    {
        $this->get('/panel')->assertRedirect('/login');
    }

    public function test_usuario_activo_inicia_sesion_con_datos_correctos(): void
    {
        $usuario = User::factory()->create(['rol' => 'secretaria']);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])
            ->assertRedirect('/panel');

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_no_inicia_sesion_con_contrasena_incorrecta(): void
    {
        $usuario = User::factory()->create();

        $this->post('/login', ['email' => $usuario->email, 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_usuario_inactivo_no_puede_iniciar_sesion(): void
    {
        $usuario = User::factory()->create(['activo' => false]);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_la_contrasena_se_guarda_cifrada(): void
    {
        $usuario = User::factory()->create(['password' => 'MiClave123']);

        $this->assertNotSame('MiClave123', $usuario->getRawOriginal('password'));
        $this->assertTrue(password_verify('MiClave123', $usuario->getRawOriginal('password')));
    }

    public function test_campos_obligatorios(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_cerrar_sesion(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_admin_puede_ver_usuarios(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'admin']))
            ->get('/usuarios')
            ->assertOk()
            ->assertSee('Usuarios del sistema');
    }

    public function test_secretaria_no_puede_ver_usuarios(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'secretaria']))
            ->get('/usuarios')
            ->assertForbidden();
    }

    public function test_bloquea_despues_de_cinco_intentos_fallidos(): void
    {
        $usuario = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $usuario->email, 'password' => 'mala']);
        }

        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])
            ->assertStatus(429);
    }
}