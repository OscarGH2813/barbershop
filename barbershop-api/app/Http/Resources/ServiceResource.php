<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'description'      => $this->description,
            'duration_minutes' => $this->duration_minutes,
            'base_price'       => (float) $this->base_price,
            'max_price'        => (float) $this->max_price,
            'image'            => $this->image,
            'is_active'        => $this->is_active,
            'sort_order'       => $this->sort_order,

            // Precio dinámico calculado si se pasó en el contexto (Fase 3)
            'calculated_price' => $this->when(
                isset($this->calculated_price),
                (float) $this->calculated_price
            ),
        ];
    }
}
