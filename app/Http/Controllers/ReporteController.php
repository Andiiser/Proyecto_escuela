<?php

namespace App\Http\Controllers;

use App\Http\Requests\CursoRequest;
use App\Models\Curso;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Reporte "Listado por salón": estudiantes matriculados en un curso con su estado de pagos.
 *
 * Entradas: año lectivo y curso; formato (pantalla o csv).
 * Salidas: listado con resumen del salón en pantalla, o archivo CSV para abrir en Excel.
 */
class ReporteController extends Controller
{
    public function salon(Request $request): View|StreamedResponse
    {
        $anio = (int) $request->query('anio', now()->year);
        $cursos = Curso::all()
            ->sortBy(fn (Curso $c) => [array_search($c->grado, CursoRequest::GRADOS), $c->jornada, $c->grupo])
            ->values();
        $curso = $cursos->firstWhere('id', (int) $request->query('curso')) ?? $cursos->first();

        $filas = $curso ? $this->filas($curso, $anio) : collect();

        if ($curso && $request->query('formato') === 'csv') {
            return $this->descargarCsv($curso, $anio, $filas);
        }

        $resumen = [
            'estudiantes' => $filas->count(),
            'al_dia' => $filas->where('estado', 'al_dia')->count(),
            'pendientes' => $filas->where('estado', 'pendiente')->count(),
            'vencidos' => $filas->where('estado', 'vencido')->count(),
            'saldo' => $filas->sum('saldo'),
            'recaudado' => $filas->sum('pagado'),
        ];

        return view('reportes.salon', compact('cursos', 'curso', 'anio', 'filas', 'resumen'));
    }

    /** Una fila por matrícula activa del curso en el año, ordenada por apellido. */
    private function filas(Curso $curso, int $anio): Collection
    {
        return Matricula::with(['estudiante.acudiente', 'pagos'])
            ->where('curso_id', $curso->id)
            ->where('anio_lectivo', $anio)
            ->where('estado', 'activa')
            ->get()
            ->map(function (Matricula $matricula) {
                $cuenta = $matricula->estadoDeCuenta();
                $ultimo = $matricula->pagos->sortByDesc('fecha_pago')->sortByDesc('id')->first();

                return [
                    'matricula' => $matricula,
                    'estudiante' => $matricula->estudiante,
                    'matricula_pagada' => $cuenta['matricula_pagada'],
                    'pensiones_pagadas' => count($cuenta['meses_pagados']),
                    'meses_vencidos' => $matricula->mesesVencidos($cuenta),
                    'ultimo_pago' => $ultimo,
                    'pagado' => $cuenta['total_pagado'],
                    'saldo' => $cuenta['saldo'],
                    'estado' => $matricula->estadoDePago($cuenta),
                ];
            })
            ->sortBy(fn ($fila) => $fila['estudiante']->apellidos.' '.$fila['estudiante']->nombres)
            ->values();
    }

    private function descargarCsv(Curso $curso, int $anio, Collection $filas): StreamedResponse
    {
        $nombre = 'listado-'.str_replace(['°', ' '], ['', '-'], $curso->codigo).'-'.$anio.'.csv';
        $estados = ['al_dia' => 'Al día', 'pendiente' => 'Pendiente', 'vencido' => 'Vencido'];

        return response()->streamDownload(function () use ($filas, $estados) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF"); // BOM para que Excel muestre bien las tildes.
            fputcsv($salida, ['Apellidos', 'Nombres', 'Documento', 'Acudiente', 'Teléfono acudiente',
                'Matrícula pagada', 'Pensiones pagadas', 'Meses vencidos', 'Último pago', 'Pagado', 'Saldo', 'Estado'], ';');

            foreach ($filas as $fila) {
                $estudiante = $fila['estudiante'];
                fputcsv($salida, [
                    $estudiante->apellidos,
                    $estudiante->nombres,
                    $estudiante->tipo_documento.' '.$estudiante->numero_documento,
                    $estudiante->acudiente->nombres.' '.$estudiante->acudiente->apellidos,
                    $estudiante->acudiente->telefono,
                    $fila['matricula_pagada'] ? 'Sí' : 'No',
                    $fila['pensiones_pagadas'].' de '.count(config('colegio.meses_pension')),
                    implode(', ', $fila['meses_vencidos']),
                    $fila['ultimo_pago'] ? $fila['ultimo_pago']->fecha_pago->format('d/m/Y').' - '.$fila['ultimo_pago']->descripcion : '',
                    $fila['pagado'],
                    $fila['saldo'],
                    $estados[$fila['estado']],
                ], ';');
            }

            fclose($salida);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}