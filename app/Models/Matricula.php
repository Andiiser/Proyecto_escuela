<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['estudiante_id', 'curso_id', 'anio_lectivo', 'fecha_matricula', 'estado', 'registrado_por'])]
class Matricula extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'fecha_matricula' => 'date',
            'anio_lectivo' => 'integer',
        ];
    }

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    /** Usuario (admin o secretaria) que registró la matrícula. */
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    /** Suma de todos los pagos hechos sobre esta matrícula. */
    public function totalPagado(): float
    {
        return (float) $this->pagos()->sum('valor');
    }

    /**
     * Estado de cuenta de la matrícula según las tarifas de config/colegio.php.
     * Devuelve lo que se debe pagar, lo pagado, el saldo y los meses de pensión pendientes.
     */
    public function estadoDeCuenta(): array
    {
        $pagos = $this->pagos;
        $meses = config('colegio.meses_pension');

        $totalMatricula = (float) config('colegio.valor_matricula');
        $totalPensiones = (float) config('colegio.valor_pension') * count($meses);

        $pagadoMatricula = (float) $pagos->where('concepto', 'matricula')->sum('valor');
        $pagadoPensiones = (float) $pagos->where('concepto', 'pension')->sum('valor');
        $mesesPagados = $pagos->where('concepto', 'pension')->pluck('periodo')->all();

        return [
            'total_a_pagar' => $totalMatricula + $totalPensiones,
            'total_pagado' => $pagadoMatricula + $pagadoPensiones,
            'otros_pagos' => (float) $pagos->where('concepto', 'otro')->sum('valor'),
            'saldo' => max(0, $totalMatricula - $pagadoMatricula) + max(0, $totalPensiones - $pagadoPensiones),
            'matricula_pagada' => $pagadoMatricula >= $totalMatricula,
            'meses_pagados' => array_values(array_intersect($meses, $mesesPagados)),
            'meses_pendientes' => array_values(array_diff($meses, $mesesPagados)),
        ];
    }

    /** Número de cada mes, para saber qué pensiones ya debían estar pagadas. */
    private const NUMERO_MES = [
        'Enero' => 1, 'Febrero' => 2, 'Marzo' => 3, 'Abril' => 4, 'Mayo' => 5, 'Junio' => 6,
        'Julio' => 7, 'Agosto' => 8, 'Septiembre' => 9, 'Octubre' => 10, 'Noviembre' => 11, 'Diciembre' => 12,
    ];

    /**
     * Pensiones pendientes cuyo mes ya pasó o está en curso (se cuentan como vencidas).
     * En años anteriores todas las pendientes están vencidas; en años futuros ninguna.
     */
    public function mesesVencidos(?array $cuenta = null): array
    {
        $cuenta ??= $this->estadoDeCuenta();
        $hoy = now();

        if ($this->anio_lectivo > $hoy->year) {
            return [];
        }

        return array_values(array_filter(
            $cuenta['meses_pendientes'],
            fn (string $mes) => $this->anio_lectivo < $hoy->year || (self::NUMERO_MES[$mes] ?? 13) <= $hoy->month,
        ));
    }

    /**
     * Estado de pago para reportes: "al_dia", "pendiente" (1 mes vencido o matrícula sin pagar)
     * o "vencido" (2 o más meses vencidos).
     */
    public function estadoDePago(?array $cuenta = null): string
    {
        $cuenta ??= $this->estadoDeCuenta();
        $vencidos = count($this->mesesVencidos($cuenta));

        if ($vencidos >= 2) {
            return 'vencido';
        }

        return ($vencidos === 1 || ! $cuenta['matricula_pagada']) ? 'pendiente' : 'al_dia';
    }
}