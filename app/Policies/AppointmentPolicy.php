<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**Clase que define las políticas para el modelo Appointment */
class AppointmentPolicy
{
    /**
     * Determina si el usuario puede ver cualquier modelo.
     * @param User $user el usuario que intenta ver las citas
     * @return bool true si el usuario puede ver las citas, false en caso contrario
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista', 'Empleado');
    }

    /**
     * Determina si el usuario puede ver el modelo.
     * @param User $user el usuario que intenta ver la cita
     * @param Appointment $appointment la cita que se intenta ver
     * @return bool true si el usuario puede ver la cita, false en caso contrario
     */
    public function view(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista', 'Empleado');
    }

    /**
     * Determina si el usuario puede crear un modelo.
     * @param User $user el usuario que intenta crear la cita
     * @return bool true si el usuario puede crear la cita, false en caso contrario
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede actualizar el modelo.
     * @param User $user el usuario que intenta actualizar la cita
     * @param Appointment $appointment la cita que se intenta actualizar
     * @return bool true si el usuario puede actualizar la cita, false en caso contrario 
     */
    public function update(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede eliminar el modelo.
     * @param User $user el usuario que intenta eliminar la cita
     * @param Appointment $appointment la cita que se intenta eliminar
     * @return bool true si el usuario puede eliminar la cita, false en caso contrario
     */
    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede cambiar el estado del modelo.
     * @param User $user el usuario que intenta cambiar el estado de la cita
     * @param Appointment $appointment la cita para la que se intenta cambiar el estado
     * @return bool true si el usuario puede cambiar el estado de la cita, false en caso contrario
     */
    public function changeStatus(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista', 'Empleado');
    }

    /**
     * Determina si el usuario puede restaurar el modelo.
     * @param User $user el usuario que intenta restaurar la cita
     * @param Appointment $appointment la cita que se intenta restaurar
     * @return bool true si el usuario puede restaurar la cita, false en caso contrario
     */
    public function restore(User $user, Appointment $appointment): bool
    {
        return false;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente el modelo.
     * @param User $user el usuario que intenta eliminar permanentemente la cita
     * @param Appointment $appointment la cita que se intenta eliminar permanentemente
     * @return bool true si el usuario puede eliminar permanentemente la cita, false en caso contrario
     */
    public function forceDelete(User $user, Appointment $appointment): bool
    {
        return false;
    }
}
