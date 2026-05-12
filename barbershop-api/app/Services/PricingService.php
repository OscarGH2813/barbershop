<?php

namespace App\Services;

use App\Models\DynamicPriceRule;
use App\Models\Service;
use Carbon\Carbon;

class PricingService
{
    /**
     * Calcula el precio final para un servicio en un slot de tiempo dado.
     *
     * Recorre todas las reglas activas, suma los incrementos de las que aplican,
     * y garantiza que el resultado nunca supere el max_price del servicio.
     *
     * @return array{base_price: float, increment: float, final_price: float, applied_rules: array}
     */
    public function calculate(Service $service, Carbon $startsAt): array
    {
        $rules         = DynamicPriceRule::active()->get();
        $totalIncrement = 0.0;
        $appliedRules  = [];

        foreach ($rules as $rule) {
            if ($this->ruleApplies($rule, $startsAt)) {
                $totalIncrement += (float) $rule->increment;
                $appliedRules[] = $rule->name;
            }
        }

        // El precio nunca puede superar el máximo configurado en el servicio
        $rawPrice   = (float) $service->base_price + $totalIncrement;
        $finalPrice = min($rawPrice, (float) $service->max_price);

        // Si el max_price recortó el incremento, recalculamos el incremento real aplicado
        $effectiveIncrement = $finalPrice - (float) $service->base_price;

        return [
            'base_price'    => round((float) $service->base_price, 2),
            'increment'     => round($effectiveIncrement, 2),
            'final_price'   => round($finalPrice, 2),
            'applied_rules' => $appliedRules,
        ];
    }

    /**
     * Evalúa si una regla aplica para el slot dado.
     */
    private function ruleApplies(DynamicPriceRule $rule, Carbon $startsAt): bool
    {
        return match ($rule->type) {
            'weekend'     => $this->isWeekend($startsAt),
            'hours_before'=> $this->isWithinHours($rule->conditions, $startsAt),
            'date_range'  => $this->isInDateRange($rule->conditions, $startsAt),
            'high_demand' => false, // implementado en Fase 3
            default       => false,
        };
    }

    private function isWeekend(Carbon $date): bool
    {
        return $date->isWeekend();
    }

    private function isWithinHours(?array $conditions, Carbon $startsAt): bool
    {
        if (empty($conditions['hours'])) return false;

        // Si la cita empieza en menos de X horas desde ahora, aplica el recargo
        return now()->diffInHours($startsAt, false) < $conditions['hours'];
    }

    private function isInDateRange(?array $conditions, Carbon $startsAt): bool
    {
        if (empty($conditions)) return false;

        if ($conditions['annual'] ?? false) {
            // Rango recurrente anual definido como MM-DD
            $year  = $startsAt->year;
            $start = Carbon::createFromFormat('Y-m-d', "$year-{$conditions['start_mmdd']}")->startOfDay();
            $end   = Carbon::createFromFormat('Y-m-d', "$year-{$conditions['end_mmdd']}")->endOfDay();

            return $startsAt->between($start, $end);
        }

        // Rango de fecha exacto (start_date y end_date)
        if (!empty($conditions['start_date']) && !empty($conditions['end_date'])) {
            return $startsAt->between(
                Carbon::parse($conditions['start_date'])->startOfDay(),
                Carbon::parse($conditions['end_date'])->endOfDay()
            );
        }

        return false;
    }
}
