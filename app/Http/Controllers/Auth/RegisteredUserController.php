<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Controller para manejar el registro de nuevos clientes.
 * Este controlador proporciona métodos para mostrar el formulario de registro y para manejar la solicitud de registro de un nuevo cliente.
 */
class RegisteredUserController extends Controller
{
    /**
     * Mostrar el formulario de registro.
     *
     * @return View la vista del formulario de registro
     *
     * @throws ValidationException si el formulario de registro no es válido
     * @throws ValidationException si el correo electrónico del cliente ya está registrado
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Registrar un nuevo cliente.
     *
     * @param  Request  $request  contiene la solicitud de registro del cliente
     * @return RedirectResponse redirecciona a la página de destino después del registro
     *
     * @throws ValidationException si el formulario de registro no es válido
     * @throws ValidationException si el correo electrónico del cliente ya está registrado
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'digits:9'],
            'address' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::min(8)->mixedCase()->symbols(),
            ],
        ]);

        $email = Str::lower(trim($request->email));
        $client = Client::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($client) {
            $matchesExistingProfile = $client->password === null
                && Str::lower(trim($client->name)) === Str::lower(trim($request->name))
                && Str::lower(trim($client->last_name)) === Str::lower(trim($request->last_name))
                && $client->phone === $request->phone
                && Str::lower(trim((string) $client->address)) === Str::lower(trim($request->address));

            if (! $matchesExistingProfile) {
                throw ValidationException::withMessages([
                    'email' => $client->password !== null
                        ? 'Este correo ya existe. Prueba a restablecer tu contraseña o ponte en contacto con la peluquería.'
                        : 'No se pudo validar tu perfil con los datos registrados. Ponte en contacto con la peluquería para que revisen tu información.',
                ]);
            }

            $client->forceFill([
                'password' => Hash::make($request->password),
            ])->save();
        } else {
            $client = Client::create([
                'name' => $request->name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'email' => $email,
                'password' => Hash::make($request->password),
            ]);
        }

        event(new Registered($client));

        Auth::guard('client')->login($client);

        $request->session()->regenerate();

        return redirect()->route('client.dashboard');
    }
}
