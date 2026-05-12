<?php

namespace App\Http\Controllers\Api\Barber;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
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
        $date         = $request->input('date', today()->toDateString());
        $appointments = $this->appointmentRepository->getBarberAppointments(
            $request->user()->barber->id,
            $date
        );

        return response()->json([
            'date'         => $date,
            'appointments' => AppointmentResource::collection($appointments),
        ]);
    }

    public function complete(Request $request, int $id): JsonResponse
    {
        $appointment = $this->appointmentRepository->findById($id);

        if (! $appointment) {
            return response()->json(['message' => 'Cita no encontrada.'], 404);
        }

        $this->authorize('complete', $appointment);

        $this->appointmentService->complete($appointment);

        return response()->json(['message' => 'Cita marcada como completada.']);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $appointment = $this->appointmentRepository->findById($id);

        if (! $appointment) {
            return response()->json(['message' => 'Cita no encontrada.'], 404);
        }

        $this->authorize('cancel', $appointment);

        $data = $request->validate(['reason' => ['nullable', 'string', 'max:500']]);

        $this->appointmentService->cancel($appointment, $data['reason'] ?? null);

        return response()->json(['message' => 'Cita cancelada.']);
    }
}
