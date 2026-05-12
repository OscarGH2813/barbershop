<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\LoyaltyDiscountLog;
use App\Models\LoyaltyReward;
use App\Models\User;

class LoyaltyService
{
    const DISCOUNT_PERCENTAGE   = 15.0;
    const SERVICES_FOR_DISCOUNT = 10;

    /**
     * Devuelve el porcentaje de descuento que tiene disponible el cliente.
     * Si no ha llegado a un múltiplo de 10, devuelve 0.
     */
    public function getDiscountPercentageFor(User $client): float
    {
        $loyalty = $client->loyalty;

        if (! $loyalty || ! $loyalty->hasDiscountAvailable()) {
            return 0.0;
        }

        return self::DISCOUNT_PERCENTAGE;
    }

    /**
     * Calcula el importe de descuento sobre un precio dado.
     */
    public function calculateDiscountAmount(float $price, float $percentage): float
    {
        return round($price * $percentage / 100, 2);
    }

    /**
     * Registra un servicio completado y actualiza el contador del cliente.
     * Llamar solo cuando una cita pasa a estado 'completed'.
     */
    public function recordCompletedService(Appointment $appointment): void
    {
        $loyalty = LoyaltyReward::firstOrCreate(
            ['client_id' => $appointment->client_id],
            ['completed_count' => 0, 'total_services_redeemed' => 0]
        );

        $loyalty->increment('completed_count');
        $loyalty->update(['last_service_at' => now()]);
    }

    /**
     * Registra el uso de un descuento de fidelización y descuenta del contador.
     * Llamar junto a la creación de la cita si se aplicó descuento.
     */
    public function recordDiscountApplied(Appointment $appointment, float $percentage, float $amount): void
    {
        LoyaltyDiscountLog::create([
            'client_id'           => $appointment->client_id,
            'appointment_id'      => $appointment->id,
            'discount_percentage' => $percentage,
            'discount_amount'     => $amount,
        ]);

        // Incrementar el total de recompensas canjeadas en el registro del cliente
        LoyaltyReward::where('client_id', $appointment->client_id)
            ->increment('total_services_redeemed');
    }

    /**
     * Devuelve el progreso actual del cliente hacia el siguiente descuento.
     */
    public function getProgressFor(User $client): array
    {
        $loyalty = $client->loyalty ?? new LoyaltyReward(['completed_count' => 0, 'total_services_redeemed' => 0]);

        $count         = $loyalty->completed_count;
        $nextRewardAt  = (intdiv($count, self::SERVICES_FOR_DISCOUNT) + 1) * self::SERVICES_FOR_DISCOUNT;
        $remaining     = $nextRewardAt - $count;

        return [
            'completed_count'         => $count,
            'total_services_redeemed' => $loyalty->total_services_redeemed,
            'next_reward_at'          => $nextRewardAt,
            'remaining_for_reward'    => $remaining,
            'has_discount_available'  => $loyalty->hasDiscountAvailable(),
            'discount_percentage'     => self::DISCOUNT_PERCENTAGE,
            'last_service_at'         => $loyalty->last_service_at?->toIso8601String(),
        ];
    }
}
