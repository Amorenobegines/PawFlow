<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Client;
use App\Models\Pet;

/**
 * Controlador para gestionar las mascotas.
 */
class PetController extends Controller
{
    /**
     *  Muestra una lista de todas las mascotas y clientes.
     * @return \Illuminate\View\View la vista con la lista de mascotas y clientes
     */
    public function index()
    {
        $this->authorize('viewAny', Pet::class);
        $pets = Pet::all();
        $clients = Client::all();
        return view('pets.index', compact('pets', 'clients'));
    }

    /**
     *  Muestra el formulario para crear una nueva mascota.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View la vista del formulario de creación de mascota 
     */
    public function create(Request $request)
    {
        $this->authorize('create', Pet::class);
        $pets = Pet::all();
        $clients = Client::all();
        $selectedClientId = $request->query('client_id');

        return view('pets.index', compact('pets', 'clients', 'selectedClientId'));
    }

    /**
     * Almacena una nueva mascota en la base de datos.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $this->authorize('create', Pet::class);
        $request->validate([
            'name' => 'required',
            'breed' => 'required',
            'age' => 'required|integer',
            'weight' => 'required|integer',
            'gender' => 'required|in:Male,Female,male,female',
            'allergic' => 'required|boolean',
            'photo' => 'nullable|image',
            'observations' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
        ]);

        Pet::create($request->only(['name', 'breed', 'age', 'weight', 'gender', 'allergic', 'photo', 'observations', 'client_id']));
       
        return redirect()->route('pets.index' )->with('success', 'Mascota creada correctamente.');
    }

    /**
     *  Muestra el recurso especificado.
     * @param \App\Models\Pet $pet
     * @return \Illuminate\View\View la vista del recurso especificado
     */
    public function show(Pet $pet)
    {
        $this->authorize('view', $pet);
        $pet->load(['client', 'appointments.services', 'appointments.user']);

        return view('pets.show', compact('pet'));
    }

    /**
     * Muestra el formulario para editar el recurso especificado.
     * @param \App\Models\Pet $pet
     * @return \Illuminate\View\View la vista del formulario de edición del recurso especificado
     */
    public function edit(Pet $pet)
    {
        $this->authorize('update', $pet);
        $pets = Pet::all();
        $clients = Client::all();
        return view('pets.index', compact('pets', 'pet', 'clients'));
    }

    /**
     *  Actualiza el recurso especificado en la base de datos.
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Pet $pet
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Pet $pet)
    {
        $this->authorize('update', $pet);   // Verificar si el usuario tiene permiso para actualizar la mascota

        $request->validate([
            'name' => 'required',
            'breed' => 'required',
            'age' => 'required|integer',
            'weight' => 'required|integer',
            'gender' => 'required|in:Male,Female,male,female',
            'allergic' => 'required|boolean',
            'photo' => 'nullable|image',
            'observations' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
        ]);

        $pet->update($request->only(['name', 'breed', 'age', 'weight', 'gender', 'allergic', 'photo', 'observations', 'client_id']));
       
        return redirect()->route('pets.index')->with('success', 'Mascota actualizada correctamente.');
    }


    /**
     *  Elimina el recurso especificado de la base de datos.
     * @param \App\Models\Pet $pet
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Pet $pet)
    {   // Verificar si el usuario tiene permiso para eliminar la mascota
        $this->authorize('delete', $pet);
        $pet->delete(); 
        return redirect()->route('pets.index')->with('success', 'Mascota eliminada correctamente.');
    }
}
