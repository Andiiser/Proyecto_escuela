<?php

namespace Tests\Feature;

use App\Models\Matricula;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del panel principal.
 */
class PanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_muestra_estadisticas_y_ultimos_pagos(): void
    {
        $matricula = Matricula::factory()->create();
        Pago::factory()->create(['matricula_id' => $matricula->id, 'concepto' => 'pension', 'periodo' => 'Marzo', 'valor' => 120000]);

        $this->actingAs(User::factory()->create(['rol' => 'secretaria']))
            ->get('/panel')
            ->assertOk()
            ->assertSee('Panel principal')
            ->assertSee('120.000')
            ->assertSee($matricula->estudiante->nombres)
            ->assertSee('Pensión - Marzo');
    }

    public function test_solo_el_admin_ve_el_menu_de_administracion(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'secretaria']))
            ->get('/panel')->assertDontSee('Cursos y salones');

        $this->actingAs(User::factory()->create(['rol' => 'admin']))
            ->get('/panel')->assertSee('Cursos y salones');
    }
}