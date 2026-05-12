<?php

namespace App\Http\Controllers\Api\Barber;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleBlockController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $blocks = $request->user()->barber
            ->scheduleBlocks()
            ->where('blocked_date', '>=', today())
            ->orderBy('blocked_date')
            ->get();

        return response()->json(['blocks' => $blocks]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'blocked_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time'   => ['nullable', 'date_format:H:i'],
            'end_time'     => ['nullable', 'date_format:H:i', 'after:start_time'],
            'reason'       => ['nullable', 'string', 'max:255'],
        ]);

        $block = $request->user()->barber->scheduleBlocks()->create($data);

        return response()->json(['message' => 'Bloqueo creado.', 'block' => $block], 201);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $block = $request->user()->barber->scheduleBlocks()->find($id);

        if (! $block) {
            return response()->json(['message' => 'Bloqueo no encontrado.'], 404);
        }

        $block->delete();

        return response()->json(['message' => 'Bloqueo eliminado.']);
    }
}
