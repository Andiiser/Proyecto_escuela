<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Módulo de autenticación: inicio y cierre de sesión.
 *
 * Entrada: correo y contraseña del usuario.
 * Salida: sesión iniciada y redirección al panel, o mensaje de error.
 */
class LoginController extends Controller
{
    /** Muestra el formulario de inicio de sesión. */
    public function mostrarFormulario(): View
    {
        return view('auth.login');
    }

    /** Valida las credenciales e inicia la sesión. */
    public function iniciarSesion(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Escriba un correo válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        // Solo pueden entrar usuarios activos. La contraseña se compara contra su hash (bcrypt).
        $credenciales['activo'] = true;

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            throw ValidationException::withMessages([
                'email' => 'El correo o la contraseña no son correctos, o el usuario está inactivo.',
            ])->redirectTo(route('login'));
        }

        // Nuevo identificador de sesión para evitar la fijación de sesión.
        $request->session()->regenerate();

        return redirect()->intended(route('panel'));
    }

    /** Cierra la sesión del usuario. */
    public function cerrarSesion(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('estado', 'Sesión cerrada correctamente.');
    }
}