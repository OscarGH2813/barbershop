<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Holiday;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    // Intervalo mínimo entre slots (independiente de la duración del servicio)
    const SLOT_INTERVAL_MINUTES = 30;

    public function __construct(
        private readonly PricingService $pricingService
    ) {}

    /**
     * Devuelve los slots disponibles para un barbero, servicio y fecha dados.
     * Cada slot incluye el precio dinámico calculado para ese momento.
     *
     * @return array<int, array{starts_at: string, ends_at: string, time: string, pricing: array}>
     */
    public function getAvailableSlots(Barber $barber, Service $service, Carbon $date): array
    {
        // 1. Nunca permitir reservas en el pasado
        if ($date->isPast() && ! $date->isToday()) {
            return [];
        }

        // 2. Verificar festivo global
        if ($this->isHoliday($date)) {
            return [];
        }

        // 3. Obtener el horario del barbero para ese día de la semana (ISO: 1=lunes, 7=domingo)
        $schedule = $barber->schedules()
            ->where('day_of_week', $date->isoWeekday())
            ->where('is_active', true)
            ->first();

        if (! $schedule) {
            return []; // El barbero no trabaja ese día
        }

        // 4. Verificar si el día completo está bloqueado
        $isFullDayBlocked = $barber->scheduleBlocks()
            ->whereDate('blocked_date', $date->toDateString())
            ->whereNull('start_time')
            ->exists();

        if ($isFullDayBlocked) {
            return [];
        }

        // 5. Cargar citas activas del barbero ese día (para detectar conflictos)
        $existingAppointments = $this->getExistingAppointments($barber->id, $date);

        // 6. Cargar bloqueos parciales del día
        $partialBlocks = $barber->scheduleBlocks()
            ->whereDate('blocked_date', $date->toDateString())
            ->whereNotNull('start_time')
            ->get();

        // 7. Generar y filtrar slots
        return $this->generateSlots($schedule, $service, $date, $existingAppointments, $partialBlocks);
    }

    /**
     * Genera slots de tiempo entre start_time y end_time del horario,
     * con intervalos de SLOT_INTERVAL_MINUTES, y filtra los no disponibles.
     */
    private function generateSlots(
        $schedule,
        Service $service,
        Carbon $date,
        Collection $existingAppointments,
        Collection $partialBlocks
    ): array {
        $slots = [];

        $current = Carbon::parse($date->toDateString() . ' ' . $schedule->start_time);
        // El último slot posible debe terminar antes o en end_time
        $endLimit = Carbon::parse($date->toDateString() . ' ' . $schedule->end_time)
            ->subMinutes($service->duration_minutes);

        // Si hoy, no mostrar slots que ya pasaron (añadir margen de 30 min)
        $minimumStart = now()->addMinutes(30);

        while ($current->lte($endLimit)) {
            $slotEnd = $current->copy()->addMinutes($service->duration_minutes);

            $isAvailable = $current->gte($minimumStart)
                && $this->hasNoConflictWithAppointments($current, $slotEnd, $existingAppointments)
                && $this->hasNoConflictWithBlocks($current, $slotEnd, $partialBlocks);

            if ($isAvailable) {
                $pricing = $this->pricingService->calculate($service, $current->copy());

                $slots[] = [
                    'starts_at'    => $current->toIso8601String(),
                    'ends_at'      => $slotEnd->toIso8601String(),
                    'time'         => $current->format('H:i'),
                    'pricing'      => $pricing,
                ];
            }

            $current->addMinutes(self::SLOT_INTERVAL_MINUTES);
        }

        return $slots;
    }

    /**
     * Verifica que el slot NO se solape con ninguna cita activa del barbero.
     * Lógica: hay solapamiento si (existingStart < slotEnd) AND (existingEnd > slotStart)
     */
    private function hasNoConflictWithAppointments(
        Carbon $slotStart,
        Carbon $slotEnd,
        Collection $appointments
    ): bool {
        foreach ($appointments as $apt) {
            $aptStart = Carbon::parse($apt->starts_at);
            $aptEnd   = Carbon::parse($apt->ends_at);

            if ($aptStart->lt($slotEnd) && $aptEnd->gt($slotStart)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Verifica que el slot NO caiga dentro de un bloqueo parcial del barbero.
     */
    private function hasNoConflictWithBlocks(
        Carbon $slotStart,
        Carbon $slotEnd,
        Collection $blocks
    ): bool {
        foreach ($blocks as $block) {
            $blockStart = Carbon::parse($slotStart->toDateString() . ' ' . $block->start_time);
            $blockEnd   = Carbon::parse($slotStart->toDateString() . ' ' . $block->end_time);

            if ($blockStart->lt($slotEnd) && $blockEnd->gt($slotStart)) {
                return false;
            }
        }

        return true;
    }

    private function getExistingAppointments(int $barberId, Carbon $date): Collection
    {
        return Appointment::where('barber_id', $barberId)
            ->whereDate('starts_at', $date->toDateString())
            ->whereIn('status', [
                AppointmentStatus::Pending->value,
                AppointmentStatus::Confirmed->value,
            ])
            ->get(['starts_at', 'ends_at']);
    }

    private function isHoliday(Carbon $date): bool
    {
        return Holiday::where(function ($q) use ($date) {
            // Festivo en fecha exacta
            $q->whereDate('date', $date->toDateString());
        })->orWhere(function ($q) use ($date) {
            // Festivo recurrente anual: mismo mes y día, cualquier año
            $q->where('is_recurring_annually', true)
              ->whereMonth('date', $date->month)
              ->whereDay('date', $date->day);
        })->exists();
    }
}
