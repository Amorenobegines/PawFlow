<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Service;
use App\Models\User;
use App\Services\AppointmentAvailability;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Controller para manejar las citas de los clientes.
 * Este controlador proporciona métodos para mostrar, crear, editar, actualizar y eliminar citas de los clientes
 */
class AppointmentController extends Controller
{
    /**
     * Crea una nueva instancia del controlador.
     */
    public function __construct(private AppointmentAvailability $availability)
    {
    }

    /**
     * Muestra la lista de citas del cliente autenticado.
     * @return \Illuminate\View\View la vista de la lista de citas del cliente
     * @throws ValidationException si el cliente no tiene citas
     */
    public function index()
    {
        $client = Auth::guard('client')->user();    // Obtener el cliente autenticado
        $appointments = $client->appointments()     // Obtener las citas del cliente autenticado
            ->with(['pet', 'services', 'user'])
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->get();
        // Retornar la vista de la lista de citas del cliente con las citas obtenidas
        return view('client.appointments.index', compact('appointments'));
    }

    /**
     * Muestra el formulario para crear una nueva cita.
     * @return \Illuminate\View\View la vista del formulario de creación de cita
     * @throws ValidationException si el cliente no tiene mascotas o servicios disponibles
     */
    public function create()
    {
        $client = Auth::guard('client')->user(); // Obtener el cliente autenticado
        $pets = $client->pets()->orderBy('name')->get(); // Obtener las mascotas del cliente autenticado
       
        $services = Service::orderBy('name')->get();  // Obtener los servicios disponibles ordenados por nombre
        $staff = $this->availableStaff();       // Obtener el personal disponible ordenado por nombre
        $times = $this->availability->availableTimes();
        // Retornar la vista de creación de cita con los datos necesarios
        return view('client.appointments.create', [
            'pets' => $pets,
            'services' => $services,
            'staff' => $staff,
            'times' => $times,
            'appointment' => null,
        ]);
    }

    /**
     * Muestra el formulario para editar una cita existente.
     * @param Appointment $appointment la cita a editar
     * @return \Illuminate\View\View la vista del formulario de edición de cita
     * @throws ValidationException si la cita no pertenece al cliente autenticado o no es editable
     */
    public function edit(Appointment $appointment)
    {
        $client = Auth::guard('client')->user();    // Obtener el cliente autenticado
        $appointment = $client->appointments()->with('services')->findOrFail($appointment->id);
        $this->ensureEditable($appointment); // Verificar si la cita es editable

        $pets = $client->pets()->orderBy('name')->get(); // Obtener las mascotas del cliente autenticado
        $services = Service::orderBy('name')->get();
        $staff = $this->availableStaff();
        $times = $this->availability->availableTimes(); // Obtener los horarios disponibles para la cita
        // Retornar la vista de edición de cita con los datos necesarios
        return view('client.appointments.create', compact('appointment', 'pets', 'services', 'staff', 'times'));
    }

    /**
     * Obtiene la disponibilidad de citas para un empleado en una fecha específica.
     * @param Request $request contiene la solicitud de disponibilidad de citas
     * @return \Illuminate\Http\JsonResponse la respuesta JSON con los horarios no disponibles y los horarios pasados
     * @throws ValidationException si la fecha, el empleado o los servicios no son válidos
     */
    public function availability(Request $request)
    {   // Obtener los IDs del personal disponible
        $staffIds = $this->availableStaff()->modelKeys();
        // Validar la solicitud de disponibilidad de citas
        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:'.now('Europe/Madrid')->toDateString()],
            'user_id' => ['required', Rule::in($staffIds)],
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['required', 'integer', 'distinct', 'exists:services,id'],
            'appointment_id' => ['nullable', 'integer'],
        ]);

        $appointmentId = null; // Variable para almacenar el ID de la cita si se proporciona
        // Si se proporciona un ID de cita, verificar que la cita pertenezca al cliente autenticado y sea editable
        if (! empty($validated['appointment_id'])) {
            $appointment = Auth::guard('client')->user()
                ->appointments()
                ->findOrFail($validated['appointment_id']);
            $this->ensureEditable($appointment);
            $appointmentId = $appointment->id;
        }
        // Obtener los horarios no disponibles para el empleado seleccionado en la fecha especificada
        $unavailableTimes = $this->availability->unavailableTimes(
            $validated['date'],
            (int) $validated['user_id'],
            $validated['service_ids'],
            $appointmentId
        );
        // Devolver la respuesta JSON con los horarios no disponibles y los horarios pasados
        return response()->json([
            'unavailable_times' => $unavailableTimes,
            'past_times' => $this->availability->pastTimes($validated['date']),
        ]);
    }

    /**
     * Almacena una nueva cita.
     * @param Request $request contiene la solicitud de creación de cita
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección después de crear la cita
     * @throws ValidationException si la cita no es válida
     */
    public function store(Request $request)
    {
        $client = Auth::guard('client')->user(); // Obtener el cliente autenticado
        $validated = $this->validateReservation($request, $client);
        $this->saveReservation($client, $validated);

        return redirect() // Redireccionar a la lista de citas del cliente con un mensaje de éxito
            ->route('client.appointments.index')
            ->with('success', 'Tu cita se ha reservado correctamente.');
    }

    /**
     * Actualiza una cita existente.
     * @param Request $request contiene la solicitud de actualización de cita
     * @param Appointment $appointment la cita a actualizar
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección después de actualizar la cita
     * @throws ValidationException si la cita no es válida o no pertenece al cliente autenticado
     */
    public function update(Request $request, Appointment $appointment)
    {
        $client = Auth::guard('client')->user(); // Obtener el cliente autenticado
        $appointment = $client->appointments()->findOrFail($appointment->id);
        $this->ensureEditable($appointment); // Verificar si la cita es editable
        $validated = $this->validateReservation($request, $client);
        $this->saveReservation($client, $validated, $appointment);
        // Redireccionar a la lista de citas del cliente con un mensaje de éxito
        return redirect()
            ->route('client.appointments.index')
            ->with('success', 'Los cambios de tu cita se han guardado correctamente.');
    }

    /**
     * Elimina una cita existente.
     * @param Appointment $appointment la cita a eliminar
     * @return \Illuminate\Http\RedirectResponse la respuesta de redirección después de eliminar la cita
     * @throws ValidationException si la cita no pertenece al cliente autenticado o no es editable
     */
    public function destroy(Appointment $appointment)
    {
        $client = Auth::guard('client')->user(); // Obtener el cliente autenticado
        $appointment = $client->appointments()->findOrFail($appointment->id); // Verificar si la cita pertenece al cliente autenticado
        $this->ensureEditable($appointment); // Verificar si la cita es editable
        $appointment->update(['status' => 'canceled']);
        // Redireccionar a la lista de citas del cliente con un mensaje de éxito
        return redirect()
            ->route('client.appointments.index')
            ->with('success', 'Tu cita se ha cancelado y el horario vuelve a estar disponible.');
    }

    /**
     * Valida los datos de una reserva.
     * @param Request $request contiene la solicitud de reserva
     * @param Client $client el cliente que realiza la reserva
     * @return array los datos validados
     */
    private function validateReservation(Request $request, Client $client): array
    {   
        $validated = $request->validate([ // Validar los datos de la reserva
            'pet_id' => [
                'required',
                Rule::exists('pets', 'id')->where('client_id', $client->id),
            ],
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['required', 'integer', 'distinct', 'exists:services,id'],
            'user_id' => ['required', Rule::in($this->availableStaff()->modelKeys())],
            'date' => ['required', 'date', 'after_or_equal:'.now('Europe/Madrid')->toDateString()],
            'time' => ['required', Rule::in($this->availability->availableTimes())],
        ]);
        // Validar que la fecha y hora de la reserva no sea anterior a la fecha y hora actual
        if (Carbon::parse($validated['date'].' '.$validated['time'], 'Europe/Madrid')
            ->lessThanOrEqualTo(now('Europe/Madrid'))) {
            throw ValidationException::withMessages([
                'time' => 'No se puede reservar una hora que ya ha pasado.',
            ]);
        }

        return $validated;  // Devolver los datos validados
    }

    /**
     * Guarda una reserva en la base de datos.
     * @param Client $client el cliente que realiza la reserva
     * @param array $validated los datos validados de la reserva
     * @param Appointment|null $appointment la cita a actualizar (opcional)
     * @return void
     * @throws ValidationException si el horario ya está reservado para el empleado seleccionado
     */
    private function saveReservation(Client $client, array $validated, ?Appointment $appointment = null): void
    {   // Guardar la reserva en la base de datos dentro de una transacción
        DB::transaction(function () use ($client, $validated, $appointment) {
            $slotIsBooked = in_array(
                $validated['time'],
                $this->availability->unavailableTimes(
                    $validated['date'],
                    (int) $validated['user_id'],
                    $validated['service_ids'],
                    $appointment?->id
                ),
                true
            );
            // Validar que el horario no esté reservado para el empleado seleccionado
            if ($slotIsBooked) {
                throw ValidationException::withMessages([
                    'time' => 'Ese horario ya está reservado para el empleado seleccionado. Selecciona otra hora.',
                ]);
            }
            // Si se proporciona una cita existente, actualizarla; de lo contrario, crear una nueva cita
            if ($appointment) {
                $appointment->update([
                    'pet_id' => $validated['pet_id'],
                    'date' => $validated['date'],
                    'time' => $validated['time'],
                    'user_id' => $validated['user_id'],
                ]);
                $appointment->services()->sync($validated['service_ids']);

                return;
            }
            // Crear una nueva cita para el cliente autenticado
            $appointment = $client->appointments()->create([
                'pet_id' => $validated['pet_id'],
                'date' => $validated['date'],
                'time' => $validated['time'],
                'status' => 'pending',
                'user_id' => $validated['user_id'],
            ]);

            $appointment->services()->attach($validated['service_ids']);    // Asociar los servicios seleccionados a la cita
        }); 
    }

    /**
     * Asegura que una cita sea editable.
     * @param Appointment $appointment la cita a verificar
     * @return void
     * @throws ValidationException si la cita no es editable
     */
    private function ensureEditable(Appointment $appointment): void
    {   // Verificar que la cita sea editable (pendiente y futura)
        abort_unless(
            $appointment->status === 'pending'
                && Carbon::parse($appointment->date.' '.$appointment->time, 'Europe/Madrid')
                    ->isFuture(),
            403,
            'Solo puedes modificar o cancelar citas futuras que sigan activas.'
        );
    }

    /**
     * Obtiene el personal disponible.
     * @return \Illuminate\Database\Eloquent\Collection 
     */
    private function availableStaff()
    {   // Obtener el personal disponible (usuarios con roles de Administrador, Recepcionista o Empleado)
        return User::query()
            ->whereHas('role', fn ($query) => $query->whereIn('name', ['Administrador', 'Recepcionista', 'Empleado']))
            ->orderBy('name')
            ->get(['id', 'name']);
    }

}
