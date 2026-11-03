<?php

namespace App\Models;
 
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'last_name', 'phone', 'address', 'email', 'password', 'role_id'])]
#[Hidden(['password', 'remember_token'])]

/**
 * Modelo para representar un usuario.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     *  Atributos que se pueden asignar masivamente.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     *  Obtiene la relación con el modelo Role.
     *  Relación N:1 - un usuario pertenece a un rol
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo de el usuario pertenece a un rol
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     *  Obtiene la relación con el modelo Appointment.
     *  Relación 1:N - un usuario puede tener muchas citas
     * @return \Illuminate\Database\Eloquent\Relations\HasMany de las citas que pertenecen al usuario
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    /**
     *  Verifica si el usuario tiene uno de los roles especificados.
     * @param string ...$roles roles a verificar
     * @return bool true si el usuario tiene uno de los roles especificados, false en caso contrario
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role?->name, $roles);
    }

}