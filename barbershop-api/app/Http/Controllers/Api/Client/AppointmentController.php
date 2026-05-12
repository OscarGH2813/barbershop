<?php

namespace App\Http\Controllers\Api\Client;

use App\DTOs\Appointment\CreateAppointmentDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Appointment\StoreAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Repositories\Contracts\AppointmentRepositoryInterface;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(
        private readonly AppointmentRepositoryInterface $appointmentRepository,
        private readonly AppointmentService             $appointmentService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $upcoming     = $request->boolean('upcoming', false);
        $appointments = $this->appointmentRepository->getClientAppointments(
            $request->user()->id,
            $upcoming
        );

        return response()->json([
            'appointments' => AppointmentResource::collection($appointments),
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $appointment = $this->appointmentRepository->findById($id);

        if (! $appointment) {
            return response()->json(['message' => 'Cita no encontrada.'], 404);
        }

        $this->authorize('view', $appointment);

        return response()->json([
            'appointment' => new AppointmentResource($appointment),
        ]);
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $this->authorize('create', \App\Models\Appointment::class);

        $dto = CreateAppointmentDTO::fromRequest(
            $request->validated(),
            $request->user()->id
        );

        $appointment = $this->appointmentService->book($dto);

        return response()->json([
            'message'     => 'Cita reservada correctamente.',
            'appointment' => new AppointmentResource($appointment),
        ], 201);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $appointment = $this->appointmentRepository->findById($id);

        if (! $appointment) {
            return response()->json(['message' => 'Cita no encontrada.'], 404);
        }

        $this->authorize('cancel', $appointment);

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $this->appointmentService->cancel($appointment, $data['reason'] ?? null);

        return response()->json(['message' => 'Cita cancelada correctamente.']);
    }
}
