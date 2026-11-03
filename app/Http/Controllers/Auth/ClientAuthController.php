<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Controlador para la autenticación de clientes.
 * Este controlador maneja el inicio de sesión y cierre de sesión de los clientes.
 */
class ClientAuthController extends Controller
{
    /**
     * Autenticar al cliente.
     * @param Request $request contiene los datos de autenticación del cliente
     * @return RedirectResponse redirecciona al dashboard del cliente si la autenticación es exitosa
     * @throws ValidationException al fallar la autenticación
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('client')->attempt($credentials, $request->boolean('remember'))) {

            throw ValidationException::withMessages([
                'email' => 'Las credenciales no son correctas.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(
            route('client.dashboard')
        );
    }

    /**
     * Cerrar sesión del cliente.
     * @param Request $request contiene la solicitud de cierre de sesión
     * @return RedirectResponse redirecciona a la página de inicio de sesión después de cerrar sesión
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('client')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}