<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Autenticación de la API (para la aplicación móvil) con tokens de Laravel Sanctum.
 *
 * Entrada: correo, contraseña y nombre del dispositivo.
 * Salida: token de acceso (Bearer) y datos del usuario, o error 401.
 */
class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'dispositivo' => ['nullable', 'string', 'max:60'],
        ]);

        $usuario = User::where('email', $datos['email'])->first();

        if (! $usuario || ! $usuario->activo || ! Hash::check($datos['password'], $usuario->password)) {
            return response()->json([
                'mensaje' => 'El correo o la contraseña no son correctos, o el usuario está inactivo.',
            ], 401);
        }

        $token = $usuario->createToken($datos['dispositivo'] ?? 'app-movil')->plainTextToken;

        return response()->json([
            'token' => $token,
            'tipo' => 'Bearer',
            'usuario' => $this->usuario($usuario),
        ]);
    }

    /** Revoca el token con el que se hizo la petición. */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['mensaje' => 'Sesión cerrada.']);
    }

    public function yo(Request $request): JsonResponse
    {
        return response()->json(['usuario' => $this->usuario($request->user())]);
    }

    private function usuario(User $usuario): array
    {
        return ['id' => $usuario->id, 'nombre' => $usuario->name, 'email' => $usuario->email, 'rol' => $usuario->rol];
    }
}