<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

 /**
 * Modelo para representar una mascota.
 */
class Pet extends Model
{
    /**
     * Atributos que se pueden asignar masivamente.
     * @var array<string> atributos que se pueden asignar masivamente
     */
    protected $fillable = [
        'name',
        'breed',
        'age',
        'weight',
        'gender',
        'allergic',
        'photo',
        'observations',
        'client_id',
    ];
    
    public function getGenderLabelAttribute(): string
    {
        return match (strtolower($this->gender)) {
            'male' => 'Macho',
            'female' => 'Hembra',
            default => $this->gender,
        };
    }

    /**
     *  Obtiene la relación con el modelo Client.
     *  Relación N:1 - una mascota pertenece a un cliente
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo de la mascota pertenece a un cliente
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     *  Obtiene la relación con el modelo Appointment.
     *  Relación 1:N - una mascota puede tener muchas citas
     * @return \Illuminate\Database\Eloquent\Relations\HasMany de las citas que pertenecen a la mascota
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class); 
    }

}
