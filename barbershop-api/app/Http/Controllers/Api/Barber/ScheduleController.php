<?php

namespace App\Http\Controllers\Api\Barber;

use App\Http\Controllers\Controller;
use App\Http\Resources\ScheduleResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $schedules = $request->user()->barber->schedules;

        return response()->json([
            'schedules' => ScheduleResource::collection($schedules),
        ]);
    }

    /**
     * Actualiza o crea los horarios del barbero en bloque.
     * El cliente manda un array con los 7 días de la semana.
     */
    public function upsert(Request $request): JsonResponse
    {
        $data = $request->validate([
            'schedules'                 => ['required', 'array'],
            'schedules.*.day_of_week'   => ['required', 'integer', 'between:1,7'],
            'schedules.*.start_time'    => ['required', 'date_format:H:i'],
            'schedules.*.end_time'      => ['required', 'date_format:H:i', 'after:schedules.*.start_time'],
            'schedules.*.is_active'     => ['required', 'boolean'],
        ]);

        $barber = $request->user()->barber;

        foreach ($data['schedules'] as $scheduleData) {
            $barber->schedules()->updateOrCreate(
                ['day_of_week' => $scheduleData['day_of_week']],
                [
                    'start_time' => $scheduleData['start_time'],
                    'end_time'   => $scheduleData['end_time'],
                    'is_active'  => $scheduleData['is_active'],
                ]
            );
        }

        return response()->json([
            'message'   => 'Horarios actualizados correctamente.',
            'schedules' => ScheduleResource::collection($barber->schedules()->get()),
        ]);
    }
}
