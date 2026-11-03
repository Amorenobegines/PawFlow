<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador para gestionar las mascotas del cliente.
 * Este controlador proporciona métodos para mostrar, crear, actualizar y eliminar mascotas asociadas al cliente autenticado.
 */
class PetController extends Controller
{
    /**
     * Mostrar las mascotas del cliente autenticado.
     * @return \Illuminate\View\View la vista con la lista de mascotas del cliente
     * @throws \Illuminate\Auth\Access\AuthorizationException si el cliente no está autenticado
     */
    public function index()
    {
        $client = Auth::guard('client')->user();    // Obtener el cliente autenticado

        $pets = $client->pets()->latest()->get();   // Obtener las mascotas del cliente autenticado ordenadas por fecha de creación descendente

        return view('client.pets.index', compact('pets'));  // Retornar la vista con la lista de mascotas del cliente
    }

    /**
     * Mostrar formulario para añadir una mascota.
     * @return \Illuminate\View\View la vista con el formulario para añadir una nueva mascota
     * @throws \Illuminate\Auth\Access\AuthorizationException si el cliente no está autenticado
     */
    public function create()
    {
        return view('client.pets.create');
    }

    /**
     * Guardar una nueva mascota.
     * @param Request $request la solicitud HTTP con los datos de la nueva mascota
     * @return \Illuminate\Http\RedirectResponse redirecciona a la lista de mascotas con un mensaje de éxito
     * @throws \Illuminate\Validation\ValidationException si los datos de la mascota no son válidos
     * @throws \Illuminate\Auth\Access\AuthorizationException si el cliente no está autenticado 
     */
    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();  // Obtener el cliente autenticado
        // Validar los datos de la solicitud
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'breed' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0'],
            'weight' => ['required', 'numeric', 'min:0'],
            'gender' => ['required', 'in:Male,Female'],
            'allergic' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:2047'],
            'observations' => ['nullable', 'string'],
        ]);

        $validated['client_id'] = $client->id;  // Asociar la mascota al cliente autenticado
        // Si se proporciona una foto, almacenarla y actualizar el campo 'photo'
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request
                ->file('photo')
                ->store('pets', 'public');
        }

        $client->pets()->create($validated);    // Crear la nueva mascota asociada al cliente autenticado
        // Redireccionar a la lista de mascotas con un mensaje de éxito
        return redirect()
            ->route('client.pets.index')
            ->with('success', 'Mascota añadida correctamente.');
    }

    /**
     * Mostrar formulario para editar una mascota.
     * @param Pet $pet la mascota a editar
     * @return \Illuminate\View\View la vista con el formulario para editar la mascota
     * @throws \Illuminate\Auth\Access\AuthorizationException si el cliente no está autenticado o la mascota no le pertenece
     */
    public function edit(Pet $pet)
    {
        $this->authorizeClientPet($pet); // Comprobar que la mascota pertenece al cliente autenticado

        return view('client.pets.create', compact('pet'));
    }

    /**
     * Actualizar una mascota.
     * @param Request $request la solicitud HTTP
     * @param Pet $pet la mascota a actualizar
     * @return \Illuminate\Http\RedirectResponse redirecciona a la lista de mascotas con un mensaje de éxito
     * @throws \Illuminate\Validation\ValidationException si los datos de la mascota no son válidos
     * @throws \Illuminate\Auth\Access\AuthorizationException si el cliente no está autenticado o la mascota no le pertenece
     */
    public function update(Request $request, Pet $pet)
    {   
        $this->authorizeClientPet($pet);    // Comprobar que la mascota pertenece al cliente autenticado
        // Validar los datos de la solicitud
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'breed' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0'],
            'weight' => ['required', 'numeric', 'min:0'],
            'gender' => ['required', 'in:Male,Female'],
            'allergic' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:2047'],
            'observations' => ['nullable', 'string'],
        ]);
        // Si se proporciona una nueva foto, almacenarla y actualizar el campo 'photo'
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request
                ->file('photo')
                ->store('pets', 'public');
        }

        $pet->update($validated);   // Actualizar la mascota con los datos validados
        // Redireccionar a la lista de mascotas con un mensaje de éxito
        return redirect()
            ->route('client.pets.index')
            ->with('success', 'Mascota actualizada correctamente.');
    }

    /**
     * Eliminar una mascota.
     * @param Pet $pet la mascota a eliminar
     * @return \Illuminate\Http\RedirectResponse redirecciona a la lista de mascotas con un mensaje de éxito
     * @throws \Illuminate\Auth\Access\AuthorizationException si el cliente no está autenticado o la mascota no le pertenece
     */
    public function destroy(Pet $pet)
    {
        $this->authorizeClientPet($pet);    // Comprobar que la mascota pertenece al cliente autenticado

        $pet->delete(); // Eliminar la mascota
        // Redireccionar a la lista de mascotas con un mensaje de éxito
        return redirect()
            ->route('client.pets.index')
            ->with('success', 'Mascota eliminada correctamente.');
    }

    /**
     * Comprobar que la mascota pertenece al cliente autenticado.
     * @param Pet $pet la mascota a comprobar
     * @throws \Illuminate\Auth\Access\AuthorizationException si la mascota no pertenece al cliente autenticado
     */
    private function authorizeClientPet(Pet $pet): void
    {
        $client = Auth::guard('client')->user();    // Obtener el cliente autenticado
        // Comprobar que la mascota pertenece al cliente autenticado, si no, lanzar un error 403
        abort_unless(
            $pet->client_id === $client->id,
            403
        );
    }
}