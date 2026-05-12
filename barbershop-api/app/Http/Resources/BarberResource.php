<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BarberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'bio'                  => $this->bio,
            'specialty'            => $this->specialty,
            'years_experience'     => $this->years_experience,
            'accepts_appointments' => $this->accepts_appointments,
            'average_rating'       => $this->average_rating,

            'user'     => $this->whenLoaded('user', fn() => new UserResource($this->user)),
            'services' => ServiceResource::collection($this->whenLoaded('services')),
            'schedules'=> ScheduleResource::collection($this->whenLoaded('schedules')),
        ];
    }
}
