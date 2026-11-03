<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Request para la autenticación de usuarios.
 */
class LoginRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta solicitud.
     * @return bool true si el usuario está autorizado, false de lo contrario
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     *
     * @return array<string, ValidationRule|array<mixed>|string> reglas de validación para el correo electrónico y la contraseña
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     *  Intenta autenticar las credenciales de la solicitud.
     * @throws \Illuminate\Validation\ValidationException si la autenticación falla
     * @return void 
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();    // Verifica que la solicitud no esté limitada por la tasa de intentos

        $credentials = $this->only('email', 'password');
        $remember = $this->boolean('remember');
        // Intenta autenticar al usuario con las credenciales proporcionadas
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            Auth::guard('client')->logout();
        } elseif (Auth::guard('client')->attempt($credentials, $remember)) {    // Intenta autenticar al usuario con el guard de cliente
            Auth::guard('web')->logout();
        } else {    // Si la autenticación falla, incrementa el contador de intentos fallidos
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());   // Limpia el contador de intentos fallidos si la autenticación es exitosa
    }

    /**
     *  Verifica que la solicitud de inicio de sesión no esté limitada por la tasa de intentos.
     *
     * @throws ValidationException si la solicitud está limitada por la tasa de intentos
     * @return void de lo contrario
     */
    public function ensureIsNotRateLimited(): void
    {   // Verifica si el usuario ha excedido el número máximo de intentos permitidos
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));  // Dispara un evento de bloqueo si se exceden los intentos permitidos

        $seconds = RateLimiter::availableIn($this->throttleKey());
        // Lanza una excepción de validación con un mensaje que indica que el usuario ha sido bloqueado temporalmente
        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     *  Obtiene la clave de limitación de tasa para la solicitud.
     * @return string la clave de limitación de tasa basada en el correo electrónico y la dirección IP del usuario
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
