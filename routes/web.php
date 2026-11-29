<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Rutas para visitantes (sin sesión iniciada)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'mostrarFormulario'])->name('login');
    // Máximo 5 intentos por minuto para frenar ataques de fuerza bruta.
    Route::post('/login', [LoginController::class, 'iniciarSesion'])->middleware('throttle:5,1');
});

// Rutas protegidas: requieren sesión iniciada
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/panel');
    Route::get('/panel', PanelController::class)->name('panel');
    Route::post('/logout', [LoginController::class, 'cerrarSesion'])->name('logout');

    // Estudiantes y acudientes: admin y secretaria
    Route::middleware('rol:admin,secretaria')->group(function () {
        Route::resource('estudiantes', EstudianteController::class)->except('destroy');
        Route::patch('estudiantes/{estudiante}/estado', [EstudianteController::class, 'cambiarEstado'])
            ->name('estudiantes.estado');

        Route::resource('matriculas', MatriculaController::class)->only(['index', 'create', 'store', 'show']);
        Route::patch('matriculas/{matricula}/estado', [MatriculaController::class, 'cambiarEstado'])
            ->name('matriculas.estado');

        Route::resource('pagos', PagoController::class)->only(['index', 'create', 'store', 'show']);

        Route::get('reportes/salon', [ReporteController::class, 'salon'])->name('reportes.salon');
    });

    // Solo administradores
    Route::middleware('rol:admin')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::resource('cursos', CursoController::class)->except(['show', 'destroy']);
    });
});