<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Controller para manejar la solicitud de enlace de restablecimiento de contraseña del usuario.
 * Este controlador proporciona métodos para mostrar la vista de solicitud de enlace de restablecimiento de contraseña y para manejar la solicitud de enlace de restablecimiento de contraseña.
 */
class PasswordResetLinkController extends Controller
{
    /**
     * Retorna la vista de solicitud de enlace de restablecimiento de contraseña.
     * @return View la vista de solicitud de enlace de restablecimiento de contraseña
     * @throws ValidationException si el correo electrónico del usuario no es válido
     * @throws ValidationException si el correo electrónico del usuario no está registrado o verificado
     * @throws ValidationException si el correo electrónico del usuario no tiene permisos para restablecer la contraseña
     * @throws ValidationException si el correo electrónico del usuario no tiene una cuenta activa
     * @throws ValidationException si el correo electrónico del usuario no tiene una cuenta válida
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }
}
