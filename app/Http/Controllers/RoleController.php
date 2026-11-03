<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

/**
 * Controlador para gestionar los roles de usuario.
 */
class RoleController extends Controller
{
    /**
     *  Muestra una lista de todos los roles.
     * @return \Illuminate\View\View la vista con la lista de roles
     */
    public function index(Request $request)
    {
        $roles = Role::all();   // Obtiene todos los roles de la base de datos
        return view('roles.index', compact('roles'));
    }

    /**
     *  Muestra el formulario para crear un nuevo rol.
     * @return \Illuminate\View\View la vista del formulario de creación de rol 
     */
    public function create()
    {
        $roles = Role::all();   // Obtiene todos los roles de la base de datos
        return view('roles.index', compact('roles'));       // Retorna la vista del formulario de creación de rol
    }

    /**
     *  Almacena el recurso recién creado en el almacenamiento.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {   // Valida que el nombre del rol sea único y requerido
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        Role::create($request->only(['name'])); // Crea un nuevo rol en la base de datos con el nombre proporcionado

        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente.');
    }

    /**
     *  Muestra el recurso especificado.
     * @param string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function show(string $id)
    {
        return redirect()->route('roles.index');
    }

    /**
     *  Muestra el formulario para editar el recurso especificado.
     * @param string $id
     * @return \Illuminate\View\View
     */
    public function edit(string $id)
    {
        $roles = Role::all();   // Obtiene todos los roles de la base de datos
        $role = Role::findOrFail($id);
        return view('roles.index', compact('role', 'roles'))->with('isEdit', true);
    }

    /**
     *  Actualiza el recurso especificado en el almacenamiento.
     * @param \Illuminate\Http\Request $request datos del formulario de actualización
     * @param string $id del rol a actualizar
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);  // Obtiene el rol de la base de datos o lanza un error 404 si no existe
        $role->update($request->only(['name']));
        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    /**
     *  Elimina el recurso especificado del almacenamiento.
     * @param string $id del rol a eliminar
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);      // Obtiene el rol de la base de datos o lanza un error 404 si no existe
        $role->delete();    // Elimina el rol de la base de datos
        // Redirige al usuario a la lista de roles con un mensaje de éxito
        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
