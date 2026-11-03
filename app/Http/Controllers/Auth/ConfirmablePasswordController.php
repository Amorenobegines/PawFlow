<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Controller para manejar la confirmación de contraseña del usuario.
 * Este controlador proporciona métodos para mostrar la vista de confirmación de contraseña y para confirmar la contraseña
 */
class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     * @return View la vista de confirmación de contraseña
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     * @param Request $request contiene la solicitud de confirmación de contraseña
     * @return RedirectResponse redirecciona a la página de destino después de confirmar la contraseña
     * @throws ValidationException si la contraseña no es válida
     */
    public function store(Request $request): RedirectResponse
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
