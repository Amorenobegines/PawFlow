<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Service;

/**
 * Controlador para gestionar los servicios.
 */
class ServiceController extends Controller
{
    /**
     *  Muestra una lista de todos los servicios.
     * @return \Illuminate\View\View la vista con la lista de servicios
     */
    public function index()
    {
        $this->authorize('viewAny', Service::class);    // Autoriza la acción de ver todos los servicios
        $services = Service::all();         // Obtiene todos los servicios de la base de datos
        return view('services.index', compact('services'));     // Retorna la vista con la lista de servicios
    }

    /**
     *  Muestra el formulario para crear un nuevo servicio.
     * @return \Illuminate\View\View la vista del formulario de creación de servicio
     * 
     */
    public function create()
    {
        $this->authorize('create', Service::class); // Autoriza la acción de crear un nuevo servicio
        return view('services.create');

    }

    /**
     *  Almacena el recurso recién creado en el almacenamiento.
     * @param \Illuminate\Http\Request $request request que contiene los datos del formulario de creación de servicio
     * @return \Illuminate\Http\RedirectResponse se redirige a la lista de servicios con un mensaje de éxito
     */
    public function store(Request $request)
    {
        $this->authorize('create', Service::class); // Autoriza la acción de crear un nuevo servicio
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
        ]);
        // Crea un nuevo servicio en la base de datos con los datos proporcionados
        Service::create($request->only(['name', 'type', 'price', 'duration']));
        Session::flash('success', 'Servicio creado correctamente.');
        return redirect()->route('services.index');
 
    }

    /**
     *  Muestra el recurso especificado.
     * @param string $id
     * @return \Illuminate\View\View
     */
    public function show(string $id)
    {
        $service = Service::findOrFail($id);    // Obtiene el servicio de la base de datos o lanza un error 404 si no existe
        return view('services.show', compact('service'));
    }

    /**
     *  Muestra el formulario para editar el recurso especificado.
     * @param string $id del servicio a editar
     * @return \Illuminate\View\View el formulario de edición del servicio
     */
    public function edit(string $id)
    {
        $services = Service::all(); //  Obtiene todos los servicios de la base de datos
        $service = Service::findOrFail($id);    // Obtiene el servicio de la base de datos o lanza un error 404 si no existe
        return view('services.index', compact('services', 'service'))->with('isEdit', true);
    }

    /**
     *  Actualiza el recurso especificado en el almacenamiento.
     * @param \Illuminate\Http\Request $request datos del formulario de actualización
     * @param \App\Models\Service $service del servicio a actualizar
     * @return \Illuminate\Http\RedirectResponse se redirige a la lista de servicios con un mensaje de éxito    
     */
    public function update(Request $request, Service $service)
    {
        $this->authorize('update', $service);   // Autoriza la acción de actualizar el servicio
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
        ]);
       
        $service->update($request->only(['name', 'type', 'price', 'duration']));
        return redirect()->route('services.index')->with('success', 'Servicio actualizado correctamente.');
    }

    /**
     *  Elimina el recurso especificado del almacenamiento.
     * @param \App\Models\Service $service del servicio a eliminar
     * @return \Illuminate\Http\RedirectResponse a la lista de servicios con un mensaje de éxito
     */
    public function destroy(Service $service)
    {
        $this->authorize('delete', $service);   // Autoriza la acción de eliminar el servicio
        $service->delete();             // Elimina el servicio de la base de datos
        Session::flash('success', 'Servicio eliminado correctamente.');
        return redirect()->route('services.index'); // Redirige al usuario a la lista de servicios con un mensaje de éxito
    }
}
