<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
     * @return View la vista del formulario de registro
     * @throws ValidationException si el formulario de registro no es válido
     * @throws ValidationException si el correo electrónico del cliente ya está registrado
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Registrar un nuevo cliente.
     * @param Request $request contiene la solicitud de registro del cliente
     * @return RedirectResponse redirecciona a la página de destino después del registro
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
                'lowercase',
                'email',
                'max:255',
                'unique:clients,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::min(8)->mixedCase()->symbols(),
            ],
        ]);

        $client = Client::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Disparar el evento Registered para el nuevo cliente registrado
        event(new Registered($client));

        Auth::guard('client')->login($client); // Iniciar sesión automáticamente al cliente registrado

        $request->session()->regenerate(); // Regenerar la sesión para evitar ataques de fijación de sesión

        return redirect()->route('client.dashboard'); // Redireccionar al dashboard del cliente después del registro
    }
}