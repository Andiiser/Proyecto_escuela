<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EstudianteApiController;
use App\Http\Controllers\Api\MatriculaApiController;
use Illuminate\Support\Facades\Route;

/*
 * API REST para la aplicación móvil (APK).
 * Todas las rutas empiezan por /api. Las protegidas exigen el encabezado:
 *     Authorization: Bearer {token}
 */

// Máximo 5 intentos de inicio de sesión por minuto.
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware(['auth:sanctum', 'rol:admin,secretaria'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/usuario', [AuthController::class, 'yo']);

    Route::get('/cursos', [MatriculaApiController::class, 'cursos']);
    Route::get('/estudiantes', [EstudianteApiController::class, 'index']);
    Route::get('/estudiantes/{estudiante}', [EstudianteApiController::class, 'show']);
    Route::get('/matriculas/{matricula}/estado-cuenta', [MatriculaApiController::class, 'estadoDeCuenta']);
    Route::post('/pagos', [MatriculaApiController::class, 'registrarPago']);
});