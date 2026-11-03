<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

/**Clase que define las políticas para el modelo User */
class UserPolicy
{
    /**
     * Determina si el usuario puede ver cualquier modelo.
     * @param User $user el usuario que intenta ver los usuarios
     * @return bool true si el usuario puede ver los usuarios, false en caso contrario
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede ver el modelo.
     * @param User $user el usuario que intenta ver el usuario
     * @param User $model el usuario que se intenta ver
     * @return bool true si el usuario puede ver el usuario, false en caso contrario
     */
    public function view(User $user, User $model): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede crear modelos.
     * @param User $user el usuario que intenta crear el usuario
     * @return bool true si el usuario puede crear el usuario, false en caso contrario
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede actualizar el modelo.
     * @param User $user el usuario que intenta actualizar el usuario
     * @param User $model el usuario que se intenta actualizar
     * @return bool true si el usuario puede actualizar el usuario, false en caso contrario
     */
    public function update(User $user, User $model): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede eliminar el modelo.
     * @param User $user el usuario que intenta eliminar el usuario
     * @param User $model el usuario que se intenta eliminar
     * @return bool true si el usuario puede eliminar el usuario, false en caso contrario
     */
    public function delete(User $user, User $model): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede restaurar el modelo.
     * @param User $user el usuario que intenta restaurar el usuario
     * @param User $model el usuario que se intenta restaurar
     * @return bool true si el usuario puede restaurar el usuario, false en caso contrario
     */
    public function restore(User $user, User $model): bool
    {
        return $user->hasRole('Administrador');
    }

    /**
     * Determina si el usuario puede eliminar permanentemente el modelo.
     * @param User $user el usuario que intenta eliminar permanentemente el usuario
     * @param User $model el usuario que se intenta eliminar permanentemente
     * @return bool true si el usuario puede eliminar permanentemente el usuario, false en caso contrario
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $user->hasRole('Administrador');
    }
}
