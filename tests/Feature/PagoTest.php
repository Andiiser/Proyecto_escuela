<?php

namespace Tests\Feature;

use App\Models\Matricula;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del módulo de pagos y del estado de cuenta.
 * Tarifas usadas: matrícula $150.000 y pensión $120.000 (config/colegio.php).
 */
class PagoTest extends TestCase
{
    use RefreshDatabase;

    private User $secretaria;
    private Matricula $matricula;

    protected function setUp(): void
    {
        parent::setUp();
        config(['colegio.valor_matricula' => 150000, 'colegio.valor_pension' => 120000]);

        $this->secretaria = User::factory()->create(['rol' => 'secretaria']);
        $this->matricula = Matricula::factory()->create();
    }

    private function pago(array $cambios = []): array
    {
        return array_merge([
            'matricula_id' => $this->matricula->id,
            'concepto' => 'pension',
            'periodo' => 'Febrero',
            'valor' => 120000,
            'fecha_pago' => now()->format('Y-m-d'),
            'metodo_pago' => 'efectivo',
        ], $cambios);
    }

    public function test_sin_sesion_no_se_accede(): void
    {
        $this->get('/pagos')->assertRedirect('/login');
    }

    public function test_registra_un_pago_de_pension_y_muestra_el_recibo(): void
    {
        $respuesta = $this->actingAs($this->secretaria)->post('/pagos', $this->pago());

        $pago = Pago::first();
        $respuesta->assertRedirect("/pagos/{$pago->id}")->assertSessionHasNoErrors();
        $this->assertSame($this->secretaria->id, $pago->registrado_por);

        $this->actingAs($this->secretaria)->get("/pagos/{$pago->id}")
            ->assertOk()
            ->assertSee($pago->numero_recibo)
            ->assertSee('120.000');
    }

    public function test_no_permite_pagar_dos_veces_el_mismo_mes(): void
    {
        Pago::factory()->create(['matricula_id' => $this->matricula->id, 'concepto' => 'pension', 'periodo' => 'Febrero', 'valor' => 120000]);

        $this->actingAs($this->secretaria)->post('/pagos', $this->pago())
            ->assertSessionHasErrors('periodo');

        $this->assertSame(1, Pago::count());
    }

    public function test_la_pension_requiere_un_mes_valido(): void
    {
        $this->actingAs($this->secretaria)->post('/pagos', $this->pago(['periodo' => 'Diciembre']))
            ->assertSessionHasErrors('periodo');
    }

    public function test_no_permite_pagar_mas_que_la_mensualidad(): void
    {
        $this->actingAs($this->secretaria)->post('/pagos', $this->pago(['valor' => 200000]))
            ->assertSessionHasErrors('valor');
    }

    public function test_la_matricula_se_paga_una_sola_vez(): void
    {
        $this->actingAs($this->secretaria)
            ->post('/pagos', $this->pago(['concepto' => 'matricula', 'periodo' => null, 'valor' => 150000]))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->secretaria)
            ->post('/pagos', $this->pago(['concepto' => 'matricula', 'periodo' => null, 'valor' => 150000]))
            ->assertSessionHasErrors('concepto');
    }

    public function test_permite_abonos_a_la_matricula_sin_superar_su_valor(): void
    {
        $this->actingAs($this->secretaria)
            ->post('/pagos', $this->pago(['concepto' => 'matricula', 'periodo' => null, 'valor' => 100000]))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->secretaria)
            ->post('/pagos', $this->pago(['concepto' => 'matricula', 'periodo' => null, 'valor' => 60000]))
            ->assertSessionHasErrors('valor');
    }

    public function test_no_recibe_pagos_de_matriculas_canceladas(): void
    {
        $this->matricula->update(['estado' => 'cancelada']);

        $this->actingAs($this->secretaria)->post('/pagos', $this->pago())
            ->assertSessionHasErrors('matricula_id');
    }

    public function test_transferencia_exige_referencia(): void
    {
        $this->actingAs($this->secretaria)->post('/pagos', $this->pago(['metodo_pago' => 'transferencia']))
            ->assertSessionHasErrors('referencia');

        $this->actingAs($this->secretaria)
            ->post('/pagos', $this->pago(['metodo_pago' => 'transferencia', 'referencia' => 'NEQ-123']))
            ->assertSessionHasNoErrors();
    }

    public function test_valida_campos_obligatorios_y_fecha_futura(): void
    {
        $this->actingAs($this->secretaria)->post('/pagos', [])
            ->assertSessionHasErrors(['matricula_id', 'concepto', 'valor', 'fecha_pago', 'metodo_pago']);

        $this->actingAs($this->secretaria)
            ->post('/pagos', $this->pago(['fecha_pago' => now()->addDay()->format('Y-m-d')]))
            ->assertSessionHasErrors('fecha_pago');
    }

    public function test_calcula_el_estado_de_cuenta(): void
    {
        Pago::factory()->create(['matricula_id' => $this->matricula->id, 'concepto' => 'matricula', 'valor' => 150000]);
        Pago::factory()->create(['matricula_id' => $this->matricula->id, 'concepto' => 'pension', 'periodo' => 'Febrero', 'valor' => 120000]);
        Pago::factory()->create(['matricula_id' => $this->matricula->id, 'concepto' => 'pension', 'periodo' => 'Marzo', 'valor' => 120000]);

        $cuenta = $this->matricula->fresh()->estadoDeCuenta();

        // Total: 150.000 + 10 x 120.000 = 1.350.000. Pagado: 390.000. Saldo: 960.000.
        $this->assertEquals(1350000, $cuenta['total_a_pagar']);
        $this->assertEquals(390000, $cuenta['total_pagado']);
        $this->assertEquals(960000, $cuenta['saldo']);
        $this->assertTrue($cuenta['matricula_pagada']);
        $this->assertSame(['Febrero', 'Marzo'], $cuenta['meses_pagados']);
        $this->assertCount(8, $cuenta['meses_pendientes']);
    }

    public function test_el_formulario_muestra_el_estado_de_cuenta(): void
    {
        $this->actingAs($this->secretaria)->get("/pagos/create?matricula={$this->matricula->id}")
            ->assertOk()
            ->assertSee('Saldo pendiente')
            ->assertSee('1.350.000');
    }

    public function test_lista_y_filtra_pagos_con_total(): void
    {
        Pago::factory()->create(['matricula_id' => $this->matricula->id, 'concepto' => 'otro', 'periodo' => 'Uniforme', 'valor' => 50000]);
        Pago::factory()->create(['matricula_id' => $this->matricula->id, 'concepto' => 'pension', 'periodo' => 'Abril', 'valor' => 120000]);

        $this->actingAs($this->secretaria)->get('/pagos')
            ->assertOk()->assertSee('170.000');

        $this->actingAs($this->secretaria)->get('/pagos?concepto=otro')
            ->assertSee('Uniforme')->assertDontSee('Abril');
    }
}