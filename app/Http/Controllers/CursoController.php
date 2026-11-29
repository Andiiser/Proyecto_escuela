<?php

namespace App\Http\Controllers;

use App\Http\Requests\CursoRequest;
use App\Models\Curso;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Módulo de cursos (grado + grupo + jornada). Solo administradores.
 *
 * Entradas: grado, grupo, jornada y cupo.
 * Salidas: listado de cursos con matriculados y cupos libres del año, curso creado o actualizado.
 */
class CursoController extends Controller
{
    public function index(): View
    {
        $anio = (int) now()->year;

        $cursos = Curso::withCount(['matriculas as matriculados' => fn ($q) => $q
                ->where('anio_lectivo', $anio)->where('estado', 'activa')])
            ->get()
            ->sortBy(fn (Curso $c) => [array_search($c->grado, CursoRequest::GRADOS), $c->jornada, $c->grupo])
            ->values();

        return view('cursos.index', compact('cursos', 'anio'));
    }

    public function create(): View
    {
        return view('cursos.create', ['curso' => new Curso(['cupo' => 40])]);
    }

    public function store(CursoRequest $request): RedirectResponse
    {
        $curso = Curso::create($request->validated());

        return redirect()->route('cursos.index')->with('estado', "Curso {$curso->nombre} creado.");
    }

    public function edit(Curso $curso): View
    {
        return view('cursos.edit', compact('curso'));
    }

    public function update(CursoRequest $request, Curso $curso): RedirectResponse
    {
        $curso->update($request->validated());

        return redirect()->route('cursos.index')->with('estado', "Curso {$curso->nombre} actualizado.");
    }
}