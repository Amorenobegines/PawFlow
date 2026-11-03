<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * Controlador para gestionar el perfil del usuario.
 */
class ProfileController extends Controller
{
    /**
     * Muestra el formulario del perfil del usuario.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View la vista del formulario del perfil
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [   // Retorna la vista del formulario del perfil del usuario
            'user' => $request->user(),
        ]);
    }

    /**
     *  Actualiza la información del perfil del usuario en la base de datos.
     * @param \App\Http\Requests\ProfileUpdateRequest $request
     * @return \Illuminate\Http\RedirectResponse    
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user instanceof User && $user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $route = $user instanceof Client ? 'client.profile.edit' : 'profile.edit';

        return Redirect::route($route)->with('status', 'profile-updated');
    }

    /**
     *  Elimina la cuenta del usuario.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request): RedirectResponse
    {   // Valida la contraseña del usuario antes de eliminar la cuenta
        $user = $request->user();
        $guard = $user instanceof Client ? 'client' : 'web';

        $request->validateWithBag('userDeletion', [
            'password' => ['required', "current_password:$guard"],
        ]);

        Auth::guard($guard)->logout();

        $user->delete();    // Elimina el usuario de la base de datos

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');   // Redirige al usuario a la página de inicio después de eliminar la cuenta
    }
}
