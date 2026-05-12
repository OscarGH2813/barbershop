<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, int $appointmentId): JsonResponse
    {
        $appointment = Appointment::find($appointmentId);

        if (! $appointment) {
            return response()->json(['message' => 'Cita no encontrada.'], 404);
        }

        // Solo el cliente de la cita puede dejar reseña
        if ($appointment->client_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        // Solo citas completadas
        if ($appointment->status->value !== 'completed') {
            return response()->json(['message' => 'Solo puedes reseñar citas completadas.'], 422);
        }

        // No permitir doble reseña
        if (Review::where('appointment_id', $appointmentId)->exists()) {
            return response()->json(['message' => 'Ya has dejado una reseña para esta cita.'], 422);
        }

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $review = Review::create([
            'appointment_id' => $appointmentId,
            'client_id'      => $request->user()->id,
            'barber_id'      => $appointment->barber_id,
            'rating'         => $data['rating'],
            'comment'        => $data['comment'] ?? null,
            'is_visible'     => true,
        ]);

        // Actualizar rating medio del barbero
        $barber = $appointment->barber;
        $barber->update([
            'average_rating' => Review::where('barber_id', $barber->id)
                ->where('is_visible', true)
                ->avg('rating'),
        ]);

        return response()->json([
            'message' => 'Reseña enviada. ¡Gracias!',
            'review'  => $review,
        ], 201);
    }
}
