<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Repositories\Contracts\AppointmentRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(
        private readonly AppointmentRepositoryInterface $appointmentRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $appointments = $this->appointmentRepository->paginate(
            20,
            $request->only(['barber_id', 'client_id', 'status', 'date'])
        );

        return response()->json([
            'appointments' => AppointmentResource::collection($appointments),
            'meta' => [
                'current_page' => $appointments->currentPage(),
                'last_page'    => $appointments->lastPage(),
                'total'        => $appointments->total(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $appointment = $this->appointmentRepository->findById($id);

        if (! $appointment) {
            return response()->json(['message' => 'Cita no encontrada.'], 404);
        }

        return response()->json(['appointment' => new AppointmentResource($appointment)]);
    }
}
