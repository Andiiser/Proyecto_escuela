<?php

namespace Tests\Feature;

use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Matricula;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Pruebas del reporte "Listado por salón" y del cálculo de estado de pago.
 * La fecha se fija en el 15 de abril para que febrero, marzo y abril ya debieran estar pagados.
 */
class ReporteTest extends TestCase
{
    use RefreshDatabase;

    private User $secretaria;
    private Curso $curso;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-04-15');
        config(['colegio.valor_matricula' => 150000, 'colegio.valor_pension' => 120000]);

        $this->secretaria = User::factory()->create(['rol' => 'secretaria']);
        $this->curso = Curso::factory()->create(['grado' => '8', 'grupo' => 'B']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Crea un estudiante matriculado en el curso que pagó la matrícula (opcional) y los meses indicados. */
    private function matricular(string $nombre, bool $pagoMatricula, array $meses): Matricula
    {
        $matricula = Matricula::factory()->create([
            'curso_id' => $this->curso->id,
            'anio_lectivo' => 2026,
            'estudiante_id' => Estudiante::factory()->create(['nombres' => $nombre]),
        ]);

        if ($pagoMatricula) {
            Pago::factory()->create(['matricula_id' => $matricula->id, 'concepto' => 'matricula', 'valor' => 150000, 'fecha_pago' => '2026-01-20']);
        }

        foreach ($meses as $mes) {
            Pago::factory()->create(['matricula_id' => $matricula->id, 'concepto' => 'pension', 'periodo' => $mes, 'valor' => 120000, 'fecha_pago' => '2026-04-01']);
        }

        return $matricula;
    }

    public function test_calcula_el_estado_de_pago(): void
    {
        $alDia = $this->matricular('AlDia', true, ['Febrero', 'Marzo', 'Abril']);
        $pendiente = $this->matricular('Pendiente', true, ['Febrero', 'Marzo']);
        $vencido = $this->matricular('Vencido', true, ['Febrero']);
        $sinMatricula = $this->matricular('SinMatricula', false, ['Febrero', 'Marzo', 'Abril']);

        $this->assertSame('al_dia', $alDia->fresh()->estadoDePago());
        $this->assertSame('pendiente', $pendiente->fresh()->estadoDePago());
        $this->assertSame(['Abril'], $pendiente->fresh()->mesesVencidos());
        $this->assertSame('vencido', $vencido->fresh()->estadoDePago());
        $this->assertSame('pendiente', $sinMatricula->fresh()->estadoDePago());
    }

    public function test_muestra_el_listado_del_salon_con_resumen(): void
    {
        $this->matricular('Valentina', true, ['Febrero', 'Marzo', 'Abril']);
        $this->matricular('Sebastian', true, ['Febrero']);

        $this->actingAs($this->secretaria)
            ->get("/reportes/salon?curso={$this->curso->id}&anio=2026")
            ->assertOk()
            ->assertSee('Valentina')
            ->assertSee('Sebastian')
            ->assertSee('Al día')
            ->assertSee('Vencido')
            ->assertSee('2 vencidas (desde Marzo)');
    }

    public function test_no_incluye_matriculas_canceladas_ni_de_otros_salones(): void
    {
        $this->matricular('Incluido', true, []);
        Matricula::factory()->create(['curso_id' => $this->curso->id, 'anio_lectivo' => 2026, 'estado' => 'cancelada',
            'estudiante_id' => Estudiante::factory()->create(['nombres' => 'Cancelado'])]);
        Matricula::factory()->create(['anio_lectivo' => 2026,
            'estudiante_id' => Estudiante::factory()->create(['nombres' => 'OtroSalon'])]);

        $this->actingAs($this->secretaria)
            ->get("/reportes/salon?curso={$this->curso->id}&anio=2026")
            ->assertSee('Incluido')
            ->assertDontSee('Cancelado')
            ->assertDontSee('OtroSalon');
    }

    public function test_exporta_el_listado_en_csv(): void
    {
        $this->matricular('Valentina', true, ['Febrero']);

        $respuesta = $this->actingAs($this->secretaria)
            ->get("/reportes/salon?curso={$this->curso->id}&anio=2026&formato=csv");

        $respuesta->assertOk();
        $this->assertStringContainsString('text/csv', $respuesta->headers->get('Content-Type'));
        $this->assertStringContainsString('listado-8B-2026.csv', $respuesta->headers->get('Content-Disposition'));

        $contenido = $respuesta->streamedContent();
        $this->assertStringContainsString('Apellidos;Nombres;Documento', $contenido);
        $this->assertStringContainsString('Valentina', $contenido);
        $this->assertStringContainsString('Vencido', $contenido);
    }

    public function test_sin_sesion_no_se_accede(): void
    {
        $this->get('/reportes/salon')->assertRedirect('/login');
    }
}