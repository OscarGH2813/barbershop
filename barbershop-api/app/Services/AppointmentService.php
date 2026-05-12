<?php

namespace App\Services;

use App\DTOs\Appointment\CreateAppointmentDTO;
use App\Enums\AppointmentStatus;
use App\Exceptions\AppointmentConflictException;
use App\Exceptions\ServiceNotOfferedByBarberException;
use App\Exceptions\SlotNotAvailableException;
use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Service;
use App\Models\User;
use App\Repositories\Contracts\AppointmentRepositoryInterface;
use Illuminate\Support\Facades\DB;

class AppointmentService
{
    public function __construct(
        private readonly AppointmentRepositoryInterface $appointmentRepository,
        private readonly PricingService                 $pricingService,
        private readonly LoyaltyService                 $loyaltyService,
        private readonly AvailabilityService            $availabilityService,
    ) {}

    /**
     * Crea una cita completa con toda la lógica de negocio:
     * validación, cálculo de precio, descuento de fidelización.
     *
     * Usa una transacción para garantizar consistencia:
     * si cualquier paso falla, no se crea nada a medias.
     *
     * @throws ServiceNotOfferedByBarberException
     * @throws SlotNotAvailableException
     */
    public function book(CreateAppointmentDTO $dto): Appointment
    {
        return DB::transaction(function () use ($dto) {
            $barber  = Barber::with(['services', 'schedules', 'scheduleBlocks'])->findOrFail($dto->barberId);
            $service = Service::findOrFail($dto->serviceId);
            $client  = User::with('loyalty')->findOrFail($dto->clientId);

            // 1. El barbero debe ofrecer el servicio solicitado
            if (! $barber->services->contains($dto->serviceId)) {
                throw new ServiceNotOfferedByBarberException(
                    "El barbero no ofrece el servicio '{$service->name}'."
                );
            }

            // 2. Calcular el tiempo de fin de la cita
            $endsAt = $dto->startsAt->copy()->addMinutes($service->duration_minutes);

            // 3. Verificar que no haya conflicto con otra cita (doble reserva)
            // Usamos pessimistic locking para evitar race conditions en alta concurrencia
            $hasConflict = $this->appointmentRepository->hasConflict(
                $barber->id,
                $dto->startsAt->toDateTimeString(),
                $endsAt->toDateTimeString()
            );

            if ($hasConflict) {
                throw new SlotNotAvailableException(
                    'El horario seleccionado ya no está disponible. Por favor elige otro.'
                );
            }

            // 4. Calcular precio dinámico
            $pricing = $this->pricingService->calculate($service, $dto->startsAt);

            // 5. Verificar y calcular descuento de fidelización
            $discountPct = $this->loyaltyService->getDiscountPercentageFor($client);
            $discountAmt = 0.0;
            $finalPrice  = $pricing['final_price'];

            if ($discountPct > 0) {
                $discountAmt = $this->loyaltyService->calculateDiscountAmount($finalPrice, $discountPct);
                $finalPrice  = round($finalPrice - $discountAmt, 2);
            }

            // 6. Crear la cita
            $appointment = $this->appointmentRepository->create([
                'client_id'         => $dto->clientId,
                'barber_id'         => $dto->barberId,
                'service_id'        => $dto->serviceId,
                'starts_at'         => $dto->startsAt->toDateTimeString(),
                'ends_at'           => $endsAt->toDateTimeString(),
                'status'            => AppointmentStatus::Confirmed->value,
                'base_price'        => $pricing['base_price'],
                'dynamic_increment' => $pricing['increment'],
                'discount_amount'   => $discountAmt,
                'final_price'       => $finalPrice,
                'notes'             => $dto->notes,
            ]);

            // 7. Registrar uso del descuento de fidelización si aplica
            if ($discountAmt > 0) {
                $this->loyaltyService->recordDiscountApplied($appointment, $discountPct, $discountAmt);
            }

            return $appointment->load(['client', 'barber.user', 'service']);
        });
    }

    /**
     * Marca una cita como completada y actualiza el contador de fidelización.
     * Solo el barbero asignado o admin pueden completar.
     */
    public function complete(Appointment $appointment): Appointment
    {
        return DB::transaction(function () use ($appointment) {
            $this->appointmentRepository->update($appointment, [
                'status' => AppointmentStatus::Completed->value,
            ]);

            // Sumar al contador de servicios completados del cliente
            $this->loyaltyService->recordCompletedService($appointment);

            return $appointment->fresh();
        });
    }

    /**
     * Cancela una cita y registra el motivo.
     */
    public function cancel(Appointment $appointment, ?string $reason = null): Appointment
    {
        $this->appointmentRepository->update($appointment, [
            'status'              => AppointmentStatus::Cancelled->value,
            'cancellation_reason' => $reason,
            'cancelled_at'        => now(),
        ]);

        return $appointment->fresh();
    }
}
