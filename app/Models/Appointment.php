<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo para representar una cita.
 */
class Appointment extends Model
{
    /**
     * Atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'date',
        'time',
        'status',
        'pet_id',
        'user_id',
        'client_id',
    ];

     
    /**
     *  Obtiene la relación con el modelo Pet.
     *  Relación N:1 - una cita pertenece a un animal
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo de la cita pertenece a un animal
     */
    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    /**
     *  Obtiene la relación con el modelo User.
     *  Relación N:1 - una cita pertenece a un usuario
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo de la cita pertenece a un usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     *  Obtiene la relación con el modelo Service.
     *  Relación N:N - una cita puede tener muchos servicios
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany de la cita tiene muchos servicios
     */
    public function services()
    {
        return $this->belongsToMany(Service::class);
    }

    /**
     *  Obtiene la relación con el modelo Client.
     *  Relación N:1 - una cita pertenece a un cliente
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo de la cita pertenece a un cliente
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
