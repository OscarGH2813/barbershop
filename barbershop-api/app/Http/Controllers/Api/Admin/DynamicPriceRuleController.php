<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\DynamicPriceRule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DynamicPriceRuleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['rules' => DynamicPriceRule::orderBy('priority')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'type'       => ['required', 'string', 'in:weekend,hours_before,date_range,high_demand'],
            'increment'  => ['required', 'numeric', 'min:0'],
            'conditions' => ['nullable', 'array'],
            'is_active'  => ['sometimes', 'boolean'],
            'priority'   => ['sometimes', 'integer', 'min:0'],
        ]);

        $rule = DynamicPriceRule::create($data);
        return response()->json(['message' => 'Regla creada.', 'rule' => $rule], 201);
    }

    public function show(int $id): JsonResponse
    {
        $rule = DynamicPriceRule::find($id);
        if (! $rule) return response()->json(['message' => 'Regla no encontrada.'], 404);
        return response()->json(['rule' => $rule]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $rule = DynamicPriceRule::find($id);
        if (! $rule) return response()->json(['message' => 'Regla no encontrada.'], 404);

        $data = $request->validate([
            'name'       => ['sometimes', 'string', 'max:100'],
            'type'       => ['sometimes', 'string', 'in:weekend,hours_before,date_range,high_demand'],
            'increment'  => ['sometimes', 'numeric', 'min:0'],
            'conditions' => ['sometimes', 'nullable', 'array'],
            'is_active'  => ['sometimes', 'boolean'],
            'priority'   => ['sometimes', 'integer', 'min:0'],
        ]);

        $rule->update($data);
        return response()->json(['message' => 'Regla actualizada.', 'rule' => $rule->fresh()]);
    }

    public function destroy(int $id): JsonResponse
    {
        $rule = DynamicPriceRule::find($id);
        if (! $rule) return response()->json(['message' => 'Regla no encontrada.'], 404);
        $rule->delete();
        return response()->json(['message' => 'Regla eliminada.']);
    }
}
