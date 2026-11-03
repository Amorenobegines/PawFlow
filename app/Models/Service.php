<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /**
     * Atributos que se pueden asignar masivamente.
     * @var array<string> atributos que se pueden asignar masivamente
     */
    protected $fillable = [
        'name',
        'type',
        'price',
        'duration',
    ];

    /**
     *  Obtiene la relación con el modelo Appointment.
     *  Relación N:N - un servicio puede pertenecer a muchas citas
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany de las citas a las que pertenece el servicio
     */
    public function appointments()
    {
        return $this->belongsToMany(Appointment::class);
    }
    
}
