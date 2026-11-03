<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Controller para manejar la notificación de verificación de correo electrónico del usuario.
 * Este controlador proporciona un método para enviar una nueva notificación de verificación de correo electrónico al
 */
class EmailVerificationNotificationController extends Controller
{
    /**
     * Enviar una nueva notificación de verificación de correo electrónico al usuario.
     * @param Request $request contiene la solicitud de verificación de correo electrónico
     * @return RedirectResponse redirecciona a la página de destino después de enviar la notificación de verificación de correo electrónico
     * @throws ValidationException si el correo electrónico del usuario ya está verificado
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
