<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

/**
 * Controller para manejar la verificación de correo electrónico del usuario.
 * Este controlador proporciona un método para marcar la dirección de correo electrónico del usuario autenticado como ver
 */
class VerifyEmailController extends Controller
{
    /**
     * Marca la dirección de correo electrónico del usuario autenticado como verificada.
     * @param EmailVerificationRequest $request contiene la solicitud de verificación de correo electrónico
     * @return RedirectResponse redirecciona a la página de destino después de verificar el correo electrónico
     * @throws ValidationException si el correo electrónico del usuario ya está verificado
     * @throws ValidationException si el correo electrónico del usuario no es válido
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // Verificar si el correo electrónico del usuario ya está verificado
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }
        // Marcar la dirección de correo electrónico del usuario autenticado como verificada
        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }
        // Redireccionar al dashboard con un mensaje de éxito después de verificar el correo electrónico
        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
