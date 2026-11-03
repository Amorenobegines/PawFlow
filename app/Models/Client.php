<?php

namespace App\Models;

use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'last_name', 'phone', 'address', 'email', 'password'])] 
#[Hidden(['password', 'remember_token'])]   // Atributos que se ocultan al serializar el modelo

/**
 * Modelo para representar un cliente.
 */
class Client extends Authenticatable
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory, Notifiable;
    
    /**
     * Atributos que se pueden asignar masivamente.
     * @var array<string> atributos que se pueden asignar masivamente
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    /**
     *  Obtiene la relación con el modelo Appointment.
     *  Relación 1:N - un cliente puede tener muchas citas
     * @return \Illuminate\Database\Eloquent\Relations\HasMany de las citas que pertenecen al cliente
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     *  Obtiene la relación con el modelo Pet.
     *  Relación 1:N - un cliente puede tener muchas mascotas
     * @return \Illuminate\Database\Eloquent\Relations\HasMany de las mascotas que pertenecen al cliente
     */
    public function pets()
    {
        return $this->hasMany(Pet::class);
    }
}
