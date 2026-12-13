<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

/**
 * Controller para manejar las operaciones relacionadas con los clientes y sus mascotas.
 * 
 */
class ClientController extends Controller
{
    /**
     *  Retorna una lista de todos los clientes y sus mascotas, con la opción de filtrar por correo electrónico.
     * @param Request $request la solicitud HTTP que puede contener un filtro de correo electrónico
     * @return \Illuminate\View\View la vista que muestra la lista de clientes y sus mascotas
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para ver la lista de clientes
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Client::class); //  Comprobar que el usuario tiene permiso para ver la lista de clientes
        $query = Client::query();           // Crear una consulta para obtener todos los clientes

        // Aplicar un filtro de correo electrónico si se proporciona en la solicitud
        if ($request->filled('email_filter')) {
            $query->where('email', 'like', '%' . $request->input('email_filter') . '%');
        }
        // Obtener todos los clientes junto con sus mascotas
        $clients = $query->with('pets')->get();
        // Retornar la vista 'clients.index' con la lista de clientes y sus mascotas
        return view('clients.index', compact('clients'));
    }

    /**
     * Muestra el formulario para crear un nuevo cliente y su mascota.
     * @return \Illuminate\View\View la vista que muestra el formulario para crear un nuevo cliente
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para crear un nuevo cliente
     */
    public function create()
    {
        $this->authorize('create', Client::class);  // Comprobar que el usuario tiene permiso para crear un nuevo cliente
        $clients = Client::with('pets')->get();     // Obtener todos los clientes junto con sus mascotas
        // Retornar la vista 'clients.index' con la lista de clientes y sus mascotas
        return view('clients.index', compact('clients'));
    }

    /**
     *  Almacena un nuevo cliente y su mascota en la base de datos.
     * @param Request $request la solicitud HTTP que contiene los datos del nuevo cliente y su mascota
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección a la lista de clientes con un mensaje de éxito
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para crear un nuevo cliente
     * @throws \Illuminate\Validation\ValidationException si los datos del nuevo cliente o su mascota no son válidos
     */
    public function store(Request $request)
    {
        $this->authorize('create', Client::class);  //  Comprobar que el usuario tiene permiso para crear un nuevo cliente
        $request->validate([
            'name' => 'required',
            'last_name' => 'required',
            'phone' => 'required|digits:9',
            'address' => 'required',
            'email' => 'required|email|unique:clients,email',
            'password' => 'nullable|min:6',
            'pet_name' => 'required',
            'pet_breed' => 'required',
            'pet_age' => 'required|integer',
            'pet_weight' => 'required|integer',
            'pet_gender' => 'required|in:Male,Female',
            'pet_allergic' => 'required|boolean',
            'pet_observations' => 'nullable|string',
        ]);

        $clientData = $request->only(['name', 'last_name', 'phone', 'address', 'email']);
        // Si se proporciona una contraseña, agregarla a los datos del cliente
        if ($request->filled('password')) {
            $clientData['password'] = $request->input('password');
        }

        $client = Client::create($clientData);  // Crear un nuevo cliente en la base de datos con los datos proporcionados

        $client->pets()->create([   // Crear una nueva mascota asociada al cliente recién creado
            'name' => $request->input('pet_name'),
            'breed' => $request->input('pet_breed'),
            'age' => $request->input('pet_age'),
            'weight' => $request->input('pet_weight'),
            'gender' => $request->input('pet_gender'),
            'allergic' => (bool) $request->input('pet_allergic'),
            'observations' => $request->input('pet_observations'),
        ]);
        // Redirigir a la lista de clientes con un mensaje de éxito
        return redirect()->route('clients.index')->with('success', 'Cliente y mascota creados correctamente.');
    }

    /**
     * Muestra los detalles de un cliente específico y su mascota.
     * @param string $id el ID del cliente a mostrar
     * @return \Illuminate\View\View la vista que muestra los detalles del cliente y su mascota
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException si no se encuentra el cliente con el ID proporcionado
     */
    public function show(string $id)
    {
        $client = Client::with([
            'pets',
            'appointments' => fn ($query) => $query
                ->with(['pet', 'services', 'user'])
                ->orderByDesc('date')
                ->orderByDesc('time'),
        ])->findOrFail($id);
        $this->authorize('view', $client);

        return view('clients.show', compact('client'));
    }

    /**
     * Muestra el formulario para editar un cliente específico y su mascota.
     * @param string $id el ID del cliente a editar
     * @return \Illuminate\View\View la vista que muestra el formulario para editar el cliente y su mascota
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException si no se encuentra el cliente con el ID proporcionado
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para editar el cliente específico
     */
    public function edit(string $id)
    {
        $clients = Client::with('pets')->get(); //  Obtener todos los clientes junto con sus mascotas
        $client = Client::with('pets')->findOrFail($id);    // Obtener el cliente con el ID proporcionado o lanzar una excepción si no se encuentra
        $this->authorize('update', $client);    // Comprobar que el usuario tiene permiso para editar el cliente específico

        return view('clients.index', compact('clients', 'client')); // Retornar la vista 'clients.index' con la lista de clientes y sus mascotas, y el cliente específico a editar
    }

    /**
     * Actualiza un cliente específico y su mascota en la base de datos.
     * @param Request $request la solicitud HTTP que contiene los datos actualizados del cliente y su mascota
     * @param string $id el ID del cliente a actualizar
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección a la lista de clientes con un mensaje de éxito
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException si no se encuentra el cliente con el ID proporcionado
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para actualizar el cliente específico
     * @throws
     */
    public function update(Request $request, string $id)
    {
        $client = Client::findOrFail($id);  // Obtener el cliente con el ID proporcionado o lanzar una excepción si no se encuentra
        $this->authorize('update', $client);

        $request->validate([
            'name' => 'required',
            'last_name' => 'required',
            'phone' => 'required|digits:9',
            'address' => 'required',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'password' => 'nullable|min:6',
            'pet_name' => 'required',
            'pet_breed' => 'required',
            'pet_age' => 'required|integer',
            'pet_weight' => 'required|numeric',
            'pet_gender' => 'required|in:Male,Female',
            'pet_allergic' => 'required|boolean',
            'pet_observations' => 'nullable|string',
        ]);

        $client->update($request->only(['name', 'last_name', 'phone', 'address', 'email']));
        // Si se proporciona una nueva contraseña, actualizarla en la base de datos
        if ($request->filled('password')) {
            $client->forceFill(['password' => $request->input('password')])->save();
        }

        $petPayload = [
            'name' => $request->input('pet_name'),
            'breed' => $request->input('pet_breed'),
            'age' => $request->input('pet_age'),
            'weight' => $request->input('pet_weight'),
            'gender' => $request->input('pet_gender'),
            'allergic' => (bool) $request->input('pet_allergic'),
            'observations' => $request->input('pet_observations'),
        ];

        $pet = $client->pets()->first();
        // Si el cliente ya tiene una mascota, actualizarla; de lo contrario, crear una nueva mascota asociada al cliente
        if ($pet) {
            $pet->update($petPayload);
        } else {    // Crear una nueva mascota asociada al cliente si no tiene ninguna
            $client->pets()->create($petPayload);
        }
        // Redirigir a la lista de clientes con un mensaje de éxito
        return redirect()->route('clients.index')->with('success', 'Cliente y mascota actualizados correctamente.');
    }

    /**
     *  Elimina un cliente específico y su mascota de la base de datos.
     * @param string $id el ID del cliente a eliminar
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección a la lista de clientes con un mensaje de éxito
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException si no se encuentra el cliente con el ID proporcionado
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para eliminar el cliente específico
     */
    public function destroy(string $id)
    {
        $client = Client::findOrFail($id);  // Obtener el cliente con el ID proporcionado o lanzar una excepción si no se encuentra
        $this->authorize('delete', $client);    // Comprobar que el usuario tiene permiso para eliminar el cliente específico
        $client->delete();      // Eliminar el cliente específico y su mascota de la base de datos
        // Redirigir a la lista de clientes con un mensaje de éxito
        return redirect()->route('clients.index')->with('success', 'Cliente eliminado correctamente.');
    }
}
