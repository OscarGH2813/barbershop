<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Barber;
use App\Models\Service;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function __construct(
        private readonly AvailabilityService $availabilityService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'barber_id'  => ['required', 'integer', 'exists:barbers,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'date'       => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $barber  = Barber::with(['schedules', 'scheduleBlocks', 'services'])->findOrFail($data['barber_id']);
        $service = Service::findOrFail($data['service_id']);
        $date    = Carbon::parse($data['date']);

        $slots = $this->availabilityService->getAvailableSlots($barber, $service, $date);

        return response()->json([
            'date'    => $date->toDateString(),
            'barber'  => ['id' => $barber->id, 'name' => $barber->user->name],
            'service' => new ServiceResource($service),
            'slots'   => $slots,
            'total'   => count($slots),
        ]);
    }
}
