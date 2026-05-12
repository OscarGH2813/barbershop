<?php

namespace App\Repositories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Repositories\Contracts\AppointmentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function findById(int $id): ?Appointment
    {
        return Appointment::with(['client', 'barber.user', 'service', 'payment'])->find($id);
    }

    public function create(array $data): Appointment
    {
        return Appointment::create($data);
    }

    public function update(Appointment $appointment, array $data): Appointment
    {
        $appointment->update($data);
        return $appointment->fresh();
    }

    public function getClientAppointments(int $clientId, bool $upcoming = false): Collection
    {
        $query = Appointment::with(['barber.user', 'service', 'review'])
            ->where('client_id', $clientId);

        if ($upcoming) {
            $query->upcoming();
        }

        return $query->orderBy('starts_at', 'desc')->get();
    }

    public function getBarberAppointments(int $barberId, string $date): Collection
    {
        return Appointment::with(['client', 'service'])
            ->where('barber_id', $barberId)
            ->whereDate('starts_at', $date)
            ->whereIn('status', [AppointmentStatus::Pending->value, AppointmentStatus::Confirmed->value])
            ->orderBy('starts_at')
            ->get();
    }

    /**
     * Verifica si hay una cita activa que se solape en el rango dado para un barbero.
     * Usamos la lógica: (existingStart < newEnd) AND (existingEnd > newStart)
     */
    public function hasConflict(int $barberId, string $startsAt, string $endsAt, ?int $excludeId = null): bool
    {
        $query = Appointment::where('barber_id', $barberId)
            ->whereIn('status', [AppointmentStatus::Pending->value, AppointmentStatus::Confirmed->value])
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Appointment::with(['client', 'barber.user', 'service'])
            ->latest('starts_at');

        if (!empty($filters['barber_id'])) {
            $query->where('barber_id', $filters['barber_id']);
        }

        if (!empty($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date'])) {
            $query->whereDate('starts_at', $filters['date']);
        }

        return $query->paginate($perPage);
    }
}
