<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'starts_at'          => $this->starts_at->toIso8601String(),
            'ends_at'            => $this->ends_at->toIso8601String(),
            'status'             => $this->status->value,
            'status_label'       => $this->status->label(),
            'notes'              => $this->notes,
            'cancellation_reason'=> $this->cancellation_reason,
            'cancelled_at'       => $this->cancelled_at?->toIso8601String(),

            'pricing' => [
                'base_price'        => (float) $this->base_price,
                'dynamic_increment' => (float) $this->dynamic_increment,
                'discount_amount'   => (float) $this->discount_amount,
                'final_price'       => (float) $this->final_price,
            ],

            'client'  => $this->whenLoaded('client', fn() => new UserResource($this->client)),
            'barber'  => $this->whenLoaded('barber', fn() => new BarberResource($this->barber)),
            'service' => $this->whenLoaded('service', fn() => new ServiceResource($this->service)),
            'review'  => $this->whenLoaded('review', fn() => new ReviewResource($this->review)),

            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
