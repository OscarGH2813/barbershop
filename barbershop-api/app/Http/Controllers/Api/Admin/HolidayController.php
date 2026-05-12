<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['holidays' => Holiday::orderBy('date')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'date'                   => ['required', 'date', 'unique:holidays,date'],
            'name'                   => ['required', 'string', 'max:100'],
            'is_recurring_annually'  => ['sometimes', 'boolean'],
        ]);

        $holiday = Holiday::create($data);
        return response()->json(['message' => 'Festivo creado.', 'holiday' => $holiday], 201);
    }

    public function show(int $id): JsonResponse
    {
        $holiday = Holiday::find($id);
        if (! $holiday) return response()->json(['message' => 'Festivo no encontrado.'], 404);
        return response()->json(['holiday' => $holiday]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $holiday = Holiday::find($id);
        if (! $holiday) return response()->json(['message' => 'Festivo no encontrado.'], 404);

        $data = $request->validate([
            'date'                   => ['sometimes', 'date', "unique:holidays,date,{$id}"],
            'name'                   => ['sometimes', 'string', 'max:100'],
            'is_recurring_annually'  => ['sometimes', 'boolean'],
        ]);

        $holiday->update($data);
        return response()->json(['message' => 'Festivo actualizado.', 'holiday' => $holiday->fresh()]);
    }

    public function destroy(int $id): JsonResponse
    {
        $holiday = Holiday::find($id);
        if (! $holiday) return response()->json(['message' => 'Festivo no encontrado.'], 404);
        $holiday->delete();
        return response()->json(['message' => 'Festivo eliminado.']);
    }
}
