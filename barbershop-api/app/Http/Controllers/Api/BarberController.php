<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BarberResource;
use App\Models\Barber;
use Illuminate\Http\JsonResponse;

class BarberController extends Controller
{
    public function index(): JsonResponse
    {
        $barbers = Barber::with(['user', 'services', 'schedules'])
            ->where('accepts_appointments', true)
            ->get();

        return response()->json(['barbers' => BarberResource::collection($barbers)]);
    }
}
