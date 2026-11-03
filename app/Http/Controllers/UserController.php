<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Controlador para gestionar los usuarios.
 */
class UserController extends Controller
{

    /**
     * Muestra una lista de los recursos.
     * @param \Illuminate\Http\Request $request request que contiene los filtros de búsqueda
     * @return \Illuminate\View\View    vista con la lista de usuarios y roles
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);
        $query = User::with('role');
        // Filtra por rol si se proporciona un filtro
        if ($request->filled('role_filter')) {
            $query->where('role_id', $request->input('role_filter'));
        }
        // Filtra por correo electrónico si se proporciona un filtro
        if ($request->filled('email_filter')) {
            $query->where('email', 'like', '%' . $request->input('email_filter') . '%');
        }

        $users = $query->get(); //  Obtiene todos los usuarios de la base de datos con sus roles asociados
        $roles = Role::all();   // Obtiene todos los roles de la base de datos

        return view('users.index', compact('users', 'roles'));
    }

    /**
     * Muestra el formulario para crear un nuevo usuario.
     * @return \Illuminate\View\View la vista del formulario de creación de usuario
     */
    public function create()
    {
        $this->authorize('create', User::class);    // Autoriza la acción de crear un nuevo usuario
        $roles = Role::all();   // Obtiene todos los roles de la base de datos
        $users = User::with('role')->get();     // Obtiene todos los usuarios de la base de datos con sus roles asociados

        return view('users.index', compact('users', 'roles'));
    }

    /**
     * Almacena el recurso recién creado en el almacenamiento.
     * @param \Illuminate\Http\Request $request request que contiene los datos del formulario de creación de usuario
     * @return \Illuminate\Http\RedirectResponse redirección a la lista de usuarios con un mensaje de éxito
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);    // Autoriza la acción de crear un nuevo usuario
        $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);
        // Crea un nuevo usuario en la base de datos con los datos proporcionados
        User::create($request->only(['name', 'last_name', 'email', 'password', 'role_id']));
        // Redirige al usuario a la lista de usuarios con un mensaje de éxito
        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    /**
     * Muestra el recurso especificado.
     * @param \App\Models\User $user del usuario a mostrar
     * @return \Illuminate\View\View    vista con los detalles del usuario
     */
    public function show(User $user)
    {
        return view('users.show', compact('user')); // Retorna la vista con los detalles del usuario
    }

    /**
     * Muestra el formulario para editar el recurso especificado.
     * @param \App\Models\User $user del usuario a editar
     * @return \Illuminate\View\View    vista con el formulario de edición del usuario
     */
    public function edit(User $user)
    {
        $roles = Role::all();   // Obtiene todos los roles de la base de datos
        $users = User::with('role')->get(); // Obtiene todos los usuarios de la base de datos con sus roles asociados

        return view('users.index', compact('users', 'roles', 'user'));
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     * @param \Illuminate\Http\Request $request datos del formulario de actualización
     * @param \App\Models\User $user del usuario a actualizar
     * @return \Illuminate\Http\RedirectResponse dirección a la lista de usuarios con un mensaje de éxito
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);  // Autoriza la acción de actualizar el usuario
        $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);
        // Actualiza los datos del usuario con los datos proporcionados en el formulario
        $user->fill($request->only(['name', 'last_name', 'email', 'role_id']));
        // Actualiza la contraseña solo si se proporciona una nueva contraseña
        if ($request->filled('password')) {
            $user->password = $request->input('password');
        }

        $user->save();  // Guarda los cambios en la base de datos

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Elimina el recurso especificado del almacenamiento.
     * @param \App\Models\User $user del usuario a eliminar
     * @return \Illuminate\Http\RedirectResponse dirección a la lista de usuarios con un mensaje de éxito
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);  // Autoriza la acción de eliminar el usuario
        $user->delete();        // Elimina el usuario de la base de datos
        // Redirige al usuario a la lista de usuarios con un mensaje de éxito
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
