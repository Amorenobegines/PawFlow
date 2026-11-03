<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controlador para manejar las sesiones de autenticación.
 */
class AuthenticatedSessionController extends Controller
{
    /**
    * Muestra el formulario de inicio de sesión.
    * @return \Illuminate\View\View la vista del formulario de inicio de sesión
     */
    public function create(): View
    {
        return view('auth.login'); // Retorna la vista del formulario de inicio de sesión
    }

    /**
     * Handle an incoming authentication request.
     * @param \App\Http\Requests\Auth\LoginRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();   // Autenticar al usuario utilizando las credenciales proporcionadas en la solicitud

        $request->session()->regenerate();  // Regenerar la sesión para proteger contra ataques de fijación de sesión

        $destination = Auth::guard('client')->check()
            ? route('client.dashboard', absolute: false)
            : route('dashboard', absolute: false);

        return redirect()->intended($destination);  // Redirigir al usuario a la página de destino prevista después de iniciar sesión
    }

    /**
     * Destruye la sesión de autenticación del usuario actual y redirige a la página de inicio.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();   // Cerrar sesión del usuario autenticado en el guard 'web'

        $request->session()->invalidate();  // Invalidar la sesión actual para evitar el uso de la misma sesión después del cierre de sesión

        $request->session()->regenerateToken(); // Regenerar el token CSRF para proteger contra ataques de falsificación de solicitudes entre sitios (CSRF)

        return redirect('/');   // Redirigir al usuario a la página de inicio después de cerrar sesión
    }
}
