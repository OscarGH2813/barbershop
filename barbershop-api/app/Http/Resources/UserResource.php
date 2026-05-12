<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'avatar'     => $this->avatar,
            'is_active'  => $this->is_active,
            'roles'      => $this->whenLoaded('roles', fn() => $this->getRoleNames()),
            'created_at' => $this->created_at->toIso8601String(),

            // Solo si se cargó la relación barber
            'barber' => $this->whenLoaded('barber', fn() => new BarberResource($this->barber)),
        ];
    }
}
