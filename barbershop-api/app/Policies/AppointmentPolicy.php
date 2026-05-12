<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    // Admin puede ver todo
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin->value);
    }

    // El cliente propietario, el barbero asignado o el admin pueden ver la cita
    public function view(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->client_id
            || $user->barber?->id === $appointment->barber_id
            || $user->hasRole(UserRole::Admin->value);
    }

    // Solo clientes pueden crear citas
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Client->value);
    }

    // Solo el cliente puede cancelar su propia cita (si el estado lo permite)
    public function cancel(User $user, Appointment $appointment): bool
    {
        return ($user->id === $appointment->client_id || $user->hasRole(UserRole::Admin->value))
            && $appointment->status->isCancellable();
    }

    // Solo el barbero asignado o admin pueden completar una cita
    public function complete(User $user, Appointment $appointment): bool
    {
        return $user->barber?->id === $appointment->barber_id
            || $user->hasRole(UserRole::Admin->value);
    }
}
