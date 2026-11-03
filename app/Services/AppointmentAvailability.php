<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Support\Carbon;

/** Servicio para gestionar la disponibilidad de citas */
class AppointmentAvailability
{
    /**
     * Devuelve una lista de horas no disponibles para un usuario y fecha específicos, considerando la duración de los servicios solicitados y las citas existentes.
     * @param  string  $date la fecha para la que se desea verificar la disponibilidad
     * @param  int  $userId el ID del usuario para el que se desea verificar la disponibilidad
     * @param  array<int, int|string>  $serviceIds una lista de IDs de servicios que se desean reservar
     * @param  int|null  $exceptAppointmentId un ID de cita que se debe excluir de la verificación (opcional)
     * @return list<string>  una lista de horas no disponibles en formato 'HH:MM'
     */
    public function unavailableTimes(
        string $date,
        int $userId,
        array $serviceIds,
        ?int $exceptAppointmentId = null
    ): array {  // Calcula la duración total de los servicios solicitados, asegurando un mínimo de 30 minutos
        $requestedDuration = max(30, (int) Service::whereKey($serviceIds)->sum('duration'));

        $appointments = Appointment::query()    // Consulta las citas existentes para el usuario y fecha especificados, excluyendo la cita actual si se proporciona
            ->with('services:id,duration')
            ->whereDate('date', $date)
            ->where('status', '!=', 'canceled')
            ->where(function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->orWhereNull('user_id');
            })
            ->when($exceptAppointmentId, fn ($query) => $query->where('id', '!=', $exceptAppointmentId))
            ->get(['id', 'time']);

        $unavailableTimes = []; // Lista de horas no disponibles
        // Itera sobre todas las horas disponibles y verifica si se superponen con alguna cita existente
        foreach ($this->availableTimes() as $time) {
            $start = $this->minutesAfterMidnight($time);
            $end = $start + $requestedDuration;
            // Verifica si la cita solicitada se superpone con alguna cita existente
            foreach ($appointments as $existingAppointment) {
                $existingStart = $this->minutesAfterMidnight((string) $existingAppointment->time);
                $existingEnd = $existingStart + max(
                    30,
                    (int) $existingAppointment->services->sum('duration')
                );
                // Verifica si hay superposición entre la cita solicitada y la existente
                if ($start < $existingEnd && $end > $existingStart) {
                    $unavailableTimes[] = $time;
                    break;
                }
            }
        }

        return $unavailableTimes;   // Devuelve la lista de horas no disponibles
    }

    /**
     * Devuelve una lista de horas pasadas para una fecha específica.
     * @param  string  $date la fecha para la que se desea verificar las horas pasadas
     * @return list<string> una lista de horas pasadas en formato 'HH:MM'
     */
    public function pastTimes(string $date): array
    {   // Si la fecha no es hoy, no hay horas pasadas
        if ($date !== now('Europe/Madrid')->toDateString()) {
            return [];
        }
        // Filtra las horas disponibles para incluir solo aquellas que son anteriores a la hora actual
        return collect($this->availableTimes())
            ->filter(fn ($time) => now('Europe/Madrid')->greaterThanOrEqualTo(
                Carbon::parse($date.' '.$time, 'Europe/Madrid')
            ))
            ->values()
            ->all();
    }

    /**
     * Devuelve una lista de todas las horas disponibles en un día, desde las 9:00 hasta las 20:30, en intervalos de 30 minutos.
     * @return list<string> una lista de horas disponibles en formato 'HH:MM'
     */
    public function availableTimes(): array
    {
        $times = [];    // Lista de horas disponibles
        // Genera las horas disponibles desde las 9:00 hasta las 20:30 en intervalos de 30 minutos
        for ($hour = 9; $hour < 21; $hour++) {
            for ($minute = 0; $minute < 60; $minute += 30) {
                $times[] = sprintf('%02d:%02d', $hour, $minute);
            }
        }

        return $times;  // Devuelve la lista de horas disponibles
    }
    
    // Convierte una hora en formato 'HH:MM' a minutos desde la medianoche.
    private function minutesAfterMidnight(string $time): int
    {
        [$hours, $minutes] = array_map('intval', explode(':', substr($time, 0, 5)));

        return ($hours * 60) + $minutes;    // Devuelve el total de minutos desde la medianoche
    }
}
