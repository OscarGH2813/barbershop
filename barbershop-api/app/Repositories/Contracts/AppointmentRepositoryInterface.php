<?php

namespace App\Repositories\Contracts;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface AppointmentRepositoryInterface
{
    public function findById(int $id): ?Appointment;
    public function create(array $data): Appointment;
    public function update(Appointment $appointment, array $data): Appointment;
    public function getClientAppointments(int $clientId, bool $upcoming = false): Collection;
    public function getBarberAppointments(int $barberId, string $date): Collection;
    public function hasConflict(int $barberId, string $startsAt, string $endsAt, ?int $excludeId = null): bool;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
}
