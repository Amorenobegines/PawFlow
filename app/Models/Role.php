<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]

/**
 * Modelo para representar un rol.
 */
class Role extends Model
{
    /**
     * Atributos que se pueden asignar masivamente.
     * @var array<string> atributos que se pueden asignar masivamente
     */
    protected $fillable = ['name'];

    /**
     *  Obtiene la relación con el modelo User.
     *  Relación 1:N - un rol puede tener muchos usuarios
     * @return \Illuminate\Database\Eloquent\Relations\HasMany de los usuarios que pertenecen al rol
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }


}
