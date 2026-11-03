<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

/**Clase que define las políticas para el modelo Client */
class ClientPolicy
{
    /**
     * Determina si el usuario puede ver cualquier modelo.
     * @param User $user el usuario que intenta ver los clientes
     * @return bool true si el usuario puede ver los clientes, false en caso contrario
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede ver el modelo.
     * @param User $user el usuario que intenta ver el cliente
     * @param Client $client el cliente que se intenta ver
     * @return bool true si el usuario puede ver el cliente, false en caso contrario
     */
    public function view(User $user, Client $client): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede crear modelos.
     * @param User $user el usuario que intenta crear el cliente
     * @return bool true si el usuario puede crear el cliente, false en caso contrario
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede actualizar el modelo.
     * @param User $user el usuario que intenta actualizar el cliente
     * @param Client $client el cliente que se intenta actualizar
     * @return bool true si el usuario puede actualizar el cliente, false en caso contrario
     */
    public function update(User $user, Client $client): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede eliminar el modelo.
     * @param User $user el usuario que intenta eliminar el cliente
     * @param Client $client el cliente que se intenta eliminar
     * @return bool true si el usuario puede eliminar el cliente, false en caso contrario
     */
    public function delete(User $user, Client $client): bool
    {
        return $user->hasRole('Administrador', 'Recepcionista');
    }

    /**
     * Determina si el usuario puede restaurar el modelo.
     * @param User $user el usuario que intenta restaurar el cliente
     * @param Client $client el cliente que se intenta restaurar
     * @return bool true si el usuario puede restaurar el cliente, false en caso contrario
     */
    public function restore(User $user, Client $client): bool
    {
        return false;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente el modelo.
     * @param User $user el usuario que intenta eliminar permanentemente el cliente
     * @param Client $client el cliente que se intenta eliminar permanentemente
     * @return bool true si el usuario puede eliminar permanentemente el cliente, false en caso contrario
     */
    public function forceDelete(User $user, Client $client): bool
    {
        return false;
    }
}
