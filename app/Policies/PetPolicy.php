<?php

namespace App\Policies;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**Clase que define las políticas para el modelo Pet */
class PetPolicy
{
    /**
     * Determina si el usuario puede ver cualquier modelo.
     * @param User $user el usuario que intenta ver las mascotas
     * @return bool true si el usuario puede ver las mascotas, false en caso contrario
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista', 'Empleado');
    }

    /**
     * Determina si el usuario puede ver el modelo.
     * @param User $user el usuario que intenta ver la mascota
     * @param Pet $pet la mascota que se intenta ver
     * @return bool true si el usuario puede ver la mascota, false en caso contrario
     */
    public function view(User $user, Pet $pet): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista', 'Empleado');
    }

    /**
     * Determina si el usuario puede crear modelos.
     * @param User $user el usuario que intenta crear la mascota
     * @return bool true si el usuario puede crear la mascota, false en caso contrario
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede actualizar el modelo.
     * @param User $user el usuario que intenta actualizar la mascota
     * @param Pet $pet la mascota que se intenta actualizar
     * @return bool true si el usuario puede actualizar la mascota, false en caso contrario
     */
    public function update(User $user, Pet $pet): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede eliminar el modelo.
     * @param User $user el usuario que intenta eliminar la mascota
     * @param Pet $pet la mascota que se intenta eliminar
     * @return bool true si el usuario puede eliminar la mascota, false en caso contrario
     */
    public function delete(User $user, Pet $pet): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede restaurar el modelo.
     * @param User $user el usuario que intenta restaurar la mascota
     * @param Pet $pet la mascota que se intenta restaurar
     * @return bool true si el usuario puede restaurar la mascota, false en caso contrario
     */
    public function restore(User $user, Pet $pet): bool
    {
        return false;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente el modelo.
     * @param User $user el usuario que intenta eliminar permanentemente la mascota
     * @param Pet $pet la mascota que se intenta eliminar permanentemente
     * @return bool true si el usuario puede eliminar permanentemente la mascota, false en caso contrario
     */
    public function forceDelete(User $user, Pet $pet): bool
    {
        return false;
    }
}
