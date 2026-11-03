<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para manejar la solicitud de verificación de correo electrónico del usuario.
 * Este controlador proporciona un método para mostrar la vista de solicitud de verificación de correo electrónico al usuario.
 */
class EmailVerificationPromptController extends Controller
{
    /**
     * Retorna la vista de solicitud de verificación de correo electrónico si el usuario no ha verificado su correo electrónico, o redirige al dashboard si ya lo ha hecho.
     * @param Request $request contiene la solicitud de verificación de correo electrónico
     * @return RedirectResponse|View redirecciona al dashboard si el correo electrónico ya está verificado, o retorna la vista de solicitud de verificación de correo electrónico si no lo está
     * @throws ValidationException si el correo electrónico del usuario ya está verificado
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended(route('dashboard', absolute: false))
                    : view('auth.verify-email');
    }
}
