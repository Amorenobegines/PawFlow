<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**Clase que define las políticas para el modelo Service */
class ServicePolicy
{
    /**
     * Determina si el usuario puede ver cualquier modelo.
     * @param User $user el usuario que intenta ver los servicios
     * @return bool true si el usuario puede ver los servicios, false en caso contrario
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede ver el modelo.
     * @param User $user el usuario que intenta ver el servicio
     * @param Service $service el servicio que se intenta ver
     * @return bool true si el usuario puede ver el servicio, false en caso contrario
     */
    public function view(User $user, Service $service): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede crear modelos.
     * @param User $user el usuario que intenta crear el servicio
     * @return bool true si el usuario puede crear el servicio, false en caso contrario
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede actualizar el modelo.
     * @param User $user el usuario que intenta actualizar el servicio
     * @param Service $service el servicio que se intenta actualizar
     * @return bool true si el usuario puede actualizar el servicio, false en caso contrario
     */
    public function update(User $user, Service $service): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede eliminar el modelo.
     * @param User $user el usuario que intenta eliminar el servicio
     * @param Service $service el servicio que se intenta eliminar
     * @return bool true si el usuario puede eliminar el servicio, false en caso contrario
     */
    public function delete(User $user, Service $service): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede restaurar el modelo.
     * @param User $user el usuario que intenta restaurar el servicio
     * @param Service $service el servicio que se intenta restaurar
     * @return bool true si el usuario puede restaurar el servicio, false en caso contrario
     */
    public function restore(User $user, Service $service): bool
    {
        return false;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente el modelo.
     * @param User $user el usuario que intenta eliminar permanentemente el servicio
     * @param Service $service el servicio que se intenta eliminar permanentemente
     * @return bool true si el usuario puede eliminar permanentemente el servicio, false en caso contrario
     */
    public function forceDelete(User $user, Service $service): bool
    {
        return false;
    }
}
