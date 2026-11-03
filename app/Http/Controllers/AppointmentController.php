<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Pet;
use App\Models\Client;   
use App\Models\User;
use App\Services\AppointmentAvailability;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * Class AppointmentController
 *  
 * @package App\Http\Controllers
 */
class AppointmentController extends Controller
{
    /**
     * AppointmentController constructor.
     * @param AppointmentAvailability $availability
     */
    public function __construct(private AppointmentAvailability $availability)
    {
    }

    /**
     * retorna la vista con la lista de citas, clientes, servicios y mascotas.
     * @param Request $request la solicitud HTTP con los parámetros de búsqueda y filtrado
     * @return \Illuminate\View\View la vista con la lista de citas, clientes, servicios y mascotas
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para ver las citas
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Appointment::class);    // Comprobar que el usuario tiene permiso para ver las citas
        $clients = Client::with('pets:id,name,client_id')->get();
        $users = User::all(); // Obtener todos los usuarios para el filtro de citas
        $services = Service::all();  // Obtener todos los servicios para el filtro de citas

        $selectedClientId = $request->query('client_id');
        $selectedPetId = $request->query('pet_id');
        $selectedServiceId = $request->query('service_id');
        $selectedStatus = $request->query('status');
        $selectedUserId = $request->query('user_id');
        $searchDate = $request->query('search_date');

        $query = Appointment::with(['client', 'pet', 'services', 'user']);

        // Aplicar filtros según los parámetros de búsqueda y filtrado
        if ($selectedUserId) {
            $query->where('user_id', $selectedUserId);
        }
        if ($selectedClientId) {
            $query->where('client_id', $selectedClientId);
        }
        if ($selectedPetId) {
            $query->where('pet_id', $selectedPetId);
        }
        if ($selectedServiceId) {
            $query->whereHas('services', function ($q) use ($selectedServiceId) {
                $q->where('services.id', $selectedServiceId);
            });
        }
        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        if ($searchDate) {
            $query->whereDate('date', $searchDate);
        }

        $appointments = $query->get();  // Obtener las citas filtradas según los parámetros de búsqueda y filtrado
        // Obtener las mascotas del cliente seleccionado si hay un cliente seleccionado, de lo contrario obtener todas las mascotas
        $pets = $selectedClientId
            ? Pet::where('client_id', $selectedClientId)->select('id', 'name', 'client_id')->get()
            : Pet::select('id', 'name', 'client_id')->get();
        // Crear un array asociativo de clientes y sus mascotas para la vista
        $clientPets = $clients->mapWithKeys(fn ($client) => [
            $client->id => $client->pets->map(fn ($pet) => ['id' => $pet->id, 'name' => $pet->name])->values()->all(),
        ])->toArray();
        // Retornar la vista con la lista de citas, clientes, servicios y mascotas, y los parámetros de búsqueda y filtrado
        return view('appointments.index', compact('appointments', 'clients', 'services', 'pets', 'clientPets', 'selectedClientId', 'selectedPetId', 'selectedServiceId', 'selectedStatus', 'users', 'selectedUserId', 'searchDate'));
    }

    /**
     * Show the form for creating a new resource.
     * @return \Illuminate\View\View la vista con el formulario para crear una nueva cita
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para crear una nueva cita
     */
    public function create(Request $request)
    {
        $this->authorize('create', Appointment::class); // Comprobar que el usuario tiene permiso para crear una nueva cita
        $clients = Client::all();           // Obtener todos los clientes para el formulario de creación de cita
        $selectedClientId = $request->query('client_id');   // Obtener el cliente seleccionado si hay un cliente seleccionado, de lo contrario obtener null
        $services = Service::all();         // Obtener todos los servicios para el formulario de creación de cita
        $selectedServiceId = $request->query('service_id'); // Obtener el servicio seleccionado si hay un servicio seleccionado, de lo contrario obtener null
        $pets = Pet::select('id', 'name')->get();       // Obtener todas las mascotas para el formulario de creación de cita
        $selectedPetId = $request->query('pet_id', $selectedClientId ? Pet::where('client_id', $selectedClientId)->first()?->id : null);
        $users = User::all();               // Obtener todos los usuarios para el formulario de creación de cita
        $selectedUserId = $request->query('user_id');
        return view('appointments.create', compact('clients', 'services', 'pets', 'selectedClientId', 'selectedServiceId', 'selectedPetId', 'users', 'selectedUserId'));
    }

    /**
     * Chequea la disponibilidad de citas para un usuario y servicios específicos en una fecha determinada.
     * @param Request $request la solicitud HTTP con los parámetros de búsqueda de disponibilidad
     * @return \Illuminate\Http\JsonResponse la respuesta JSON con los horarios no disponibles y los horarios pasados para la fecha especificada
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para crear una nueva cita
     * @throws \Illuminate\Validation\ValidationException si los parámetros de búsqueda de disponibilidad no son válidos
     */
    public function availability(Request $request)
    {
        $this->authorize('create', Appointment::class); // Comprobar que el usuario tiene permiso para crear una nueva cita

        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:'.now('Europe/Madrid')->toDateString()],
            'user_id' => ['required', 'exists:users,id'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['required', 'integer', 'distinct', 'exists:services,id'],
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
        ]);
        // Obtener los horarios no disponibles para el usuario y servicios específicos en la fecha determinada
        $unavailableTimes = $this->availability->unavailableTimes(
            $validated['date'],
            (int) $validated['user_id'],
            $validated['service_ids'] ?? [],
            isset($validated['appointment_id']) ? (int) $validated['appointment_id'] : null
        );
        // Obtener los horarios pasados para la fecha determinada
        return response()->json([
            'unavailable_times' => $unavailableTimes,
            'past_times' => $this->availability->pastTimes($validated['date']),
        ]);
    }

    /**
     * Transporta la solicitud de creación de una nueva cita y guarda la cita en la base de datos.
     * @param Request $request la solicitud HTTP con los datos de la nueva cita
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección a la lista de citas con un mensaje de éxito
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para crear una nueva cita
     * @throws \Illuminate\Validation\ValidationException si los datos de la nueva cita no son válidos o si el horario seleccionado no está disponible
     */
    public function store(Request $request)
    {
        $this->authorize('create', Appointment::class); // Comprobar que el usuario tiene permiso para crear una nueva cita

        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:'.now('Europe/Madrid')->toDateString()],
            'time' => ['required', 'date_format:H:i'],
            'status' => 'required|in:pending,completed,canceled',
            'client_id' => 'required|exists:clients,id',
            'pet_id' => 'required|exists:pets,id',
            'user_id' => 'required|exists:users,id',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'required|integer|distinct|exists:services,id',
        ]);

        $this->assertSlotAvailable($validated); // Comprobar que el horario seleccionado está disponible

        $appointment = Appointment::create($request->only(['date', 'time', 'status', 'client_id', 'pet_id', 'user_id']));
        $appointment->services()->attach($validated['service_ids']);
        // Redirigir a la lista de citas con un mensaje de éxito
        return redirect()->route('appointments.index')->with('success', 'Appointment created successfully.');
    }

    /**
     * Retorna la vista con los detalles de una cita específica.
     * @param Appointment $appointment la cita específica a mostrar
     * @return \Illuminate\View\View la vista con los detalles de la cita específica
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para ver la cita específica
     */
    public function show(Appointment $appointment)
    {
        $this->authorize('view', $appointment); // Comprobar que el usuario tiene permiso para ver la cita específica
        $appointment->load(['client', 'pet', 'services', 'user']);
        // Retornar la vista con los detalles de la cita específica
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Muestra el formulario para editar una cita específica.
     * @param string $id el ID de la cita específica a editar
     * @return \Illuminate\View\View la vista con el formulario para editar la cita específica
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para editar la cita específica
     */
    public function edit(String $id)
    {
        $appointment = Appointment::with(['client', 'pet', 'services', 'user'])->findOrFail($id);
        $this->authorize('update', $appointment);
        $appointments = Appointment::with(['client', 'pet', 'services', 'user'])->get();
        $clients = Client::with('pets:id,name,client_id')->get();
        $services = Service::all();
        $pets = Pet::where('client_id', $appointment->client_id)->select('id', 'name', 'client_id')->get();
        $users = User::all();

        $clientPets = $clients->mapWithKeys(fn ($client) => [
            $client->id => $client->pets->map(fn ($pet) => ['id' => $pet->id, 'name' => $pet->name])->values()->all(),
        ])->toArray();

        $selectedClientId = $appointment->client_id;    // Obtener el ID del cliente seleccionado de la cita específica
        $selectedPetId = $appointment->pet_id;
        $selectedServiceId = $appointment->services->pluck('id')->toArray();
        $selectedStatus = $appointment->status;
        $selectedUserId = $appointment->user_id;    // Obtener el ID del usuario seleccionado de la cita específica

        return view('appointments.index', compact('appointments', 'appointment', 'clients', 'services', 'pets', 'users', 'clientPets', 'selectedClientId', 'selectedPetId', 'selectedServiceId', 'selectedStatus', 'selectedUserId'));
    }
 

    /**
     * Actualiza la cita específica en la base de datos.
     * @param Request $request la solicitud HTTP con los datos actualizados de la cita específica
     * @param Appointment $appointment la cita específica a actualizar
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección a la lista de citas con un mensaje de éxito
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para actualizar la cita específica
     * @throws \Illuminate\Validation\ValidationException si los datos actualizados de la cita específica no son válidos o si el horario seleccionado no
     */
    public function update(Request $request, Appointment $appointment)
    {
        $this->authorize('update', $appointment);   // Comprobar que el usuario tiene permiso para actualizar la cita específica
        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:'.now('Europe/Madrid')->toDateString()],
            'time' => ['required', 'date_format:H:i'],
            'status' => 'required|in:pending,completed,canceled',
            'client_id' => 'required|exists:clients,id',
            'pet_id' => 'required|exists:pets,id',
            'user_id' => 'required|exists:users,id',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'required|integer|distinct|exists:services,id',
        ]);

        $this->assertSlotAvailable($validated, $appointment);   // Comprobar que el horario seleccionado está disponible para la cita específica
        $appointment->update($request->only(['date', 'time', 'status', 'client_id', 'pet_id', 'user_id']));
        $appointment->services()->sync($validated['service_ids']);
        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully.');
    }

    /**
     * Comprueba si el espacio de tiempo seleccionado está disponible para la cita específica.
     * @param array $validated los datos validados
     * @param Appointment|null $appointment la cita específica
     * @return void
     */
    private function assertSlotAvailable(array $validated, ?Appointment $appointment = null): void
    {
        if ($validated['status'] === 'canceled') {
            return;
        }

        if (Carbon::parse($validated['date'].' '.$validated['time'], 'Europe/Madrid')
            ->lessThanOrEqualTo(now('Europe/Madrid'))) {
            throw ValidationException::withMessages([
                'time' => 'No se puede reservar una hora que ya ha pasado.',
            ]);
        }

        if (in_array(
            $validated['time'],
            $this->availability->unavailableTimes(
                $validated['date'],
                (int) $validated['user_id'],
                $validated['service_ids'],
                $appointment?->id
            ),
            true
        )) {
            throw ValidationException::withMessages([
                'time' => 'Ese horario se solapa con otra cita del empleado seleccionado.',
            ]);
        }
    }

    /**
     * Cambia el estado de la cita específica.
     * @param Request $request la solicitud HTTP con el nuevo estado
     * @param Appointment $appointment la cita específica
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección a la lista de citas con un mensaje de éxito
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para cambiar el estado de la cita específica
     * @throws \Illuminate\Validation\ValidationException si el nuevo estado no es válido
     */
    public function changeStatus(Request $request, Appointment $appointment)
    {
        $this->authorize('changeStatus', $appointment); // Comprobar que el usuario tiene permiso para cambiar el estado de la cita específica
        $request->validate([
            'status' => 'required|in:pending,completed,canceled',
        ]);
        // Cambiar el estado de la cita específica
        $appointment->update(['status' => $request->input('status')]);
        // Redirigir a la lista de citas con un mensaje de éxito
        return redirect()->route('appointments.index')->with('success', 'Appointment status updated successfully.');
    }


    /**
     * Elimina la cita específica de la base de datos.
     * @param Appointment $appointment la cita específica a eliminar
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección a la lista de citas con un mensaje de éxito
     * @throws \Illuminate\Auth\Access\AuthorizationException si el usuario no tiene permiso para eliminar la cita específica
     */
    public function destroy(Appointment $appointment)
    { 
        $this->authorize('delete', $appointment);   //  Comprobar que el usuario tiene permiso para eliminar la cita específica
        $appointment->delete();         // Eliminar la cita específica de la base de datos
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully.');
    } 
}
