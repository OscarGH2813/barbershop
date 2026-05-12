<?php

namespace App\DTOs\Appointment;

use Carbon\Carbon;

readonly class CreateAppointmentDTO
{
    public function __construct(
        public int     $clientId,
        public int     $barberId,
        public int     $serviceId,
        public Carbon  $startsAt,
        public ?string $notes = null,
    ) {}

    public static function fromRequest(array $data, int $clientId): self
    {
        return new self(
            clientId:  $clientId,
            barberId:  $data['barber_id'],
            serviceId: $data['service_id'],
            startsAt:  Carbon::parse($data['starts_at']),
            notes:     $data['notes'] ?? null,
        );
    }
}
