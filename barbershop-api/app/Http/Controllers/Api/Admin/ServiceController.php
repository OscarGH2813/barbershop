<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::withTrashed()->orderBy('sort_order')->get();
        return response()->json(['services' => ServiceResource::collection($services)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'             => ['required', 'string', 'max:100', 'unique:services'],
            'description'      => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'base_price'       => ['required', 'numeric', 'min:0'],
            'max_price'        => ['required', 'numeric', 'gte:base_price'],
            'is_active'        => ['sometimes', 'boolean'],
            'sort_order'       => ['sometimes', 'integer'],
        ]);

        $service = Service::create($data);

        return response()->json([
            'message' => 'Servicio creado.',
            'service' => new ServiceResource($service),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $service = Service::withTrashed()->find($id);

        if (! $service) {
            return response()->json(['message' => 'Servicio no encontrado.'], 404);
        }

        return response()->json(['service' => new ServiceResource($service)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $service = Service::find($id);

        if (! $service) {
            return response()->json(['message' => 'Servicio no encontrado.'], 404);
        }

        $data = $request->validate([
            'name'             => ['sometimes', 'string', 'max:100', "unique:services,name,{$id}"],
            'description'      => ['sometimes', 'nullable', 'string'],
            'duration_minutes' => ['sometimes', 'integer', 'min:5', 'max:240'],
            'base_price'       => ['sometimes', 'numeric', 'min:0'],
            'max_price'        => ['sometimes', 'numeric'],
            'is_active'        => ['sometimes', 'boolean'],
            'sort_order'       => ['sometimes', 'integer'],
        ]);

        $service->update($data);

        return response()->json([
            'message' => 'Servicio actualizado.',
            'service' => new ServiceResource($service->fresh()),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $service = Service::find($id);

        if (! $service) {
            return response()->json(['message' => 'Servicio no encontrado.'], 404);
        }

        $service->delete(); // SoftDelete

        return response()->json(['message' => 'Servicio eliminado.']);
    }
}
