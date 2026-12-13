<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Controller para manejar la actualización de contraseña del usuario.
 * Este controlador proporciona un método para actualizar la contraseña del usuario.
 */
class PasswordController extends Controller
{
    /**
     * Maneja la solicitud de actualización de contraseña del usuario.
     * @param Request $request contiene la solicitud de actualización de contraseña
     * @return RedirectResponse redirecciona a la página de destino después de actualizar la contraseña
     * @throws ValidationException si la contraseña actual no es válida o si la nueva contraseña no cumple con los requisitos de validación
     */
    public function update(Request $request): RedirectResponse
    {
        $guard = $request->routeIs('client.password.update') ? 'client' : null;

        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', $guard ? "current_password:$guard" : 'current_password'],
            'password' => ['required', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
