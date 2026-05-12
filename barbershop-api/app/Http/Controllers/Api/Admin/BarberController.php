<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\BarberResource;
use App\Models\Barber;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarberController extends Controller
{
    public function index(): JsonResponse
    {
        $barbers = Barber::with(['user', 'services'])->get();
        return response()->json(['barbers' => BarberResource::collection($barbers)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'              => ['required', 'string', 'max:100'],
            'email'             => ['required', 'email', 'unique:users'],
            'password'          => ['required', 'string', 'min:8'],
            'phone'             => ['nullable', 'string', 'max:20'],
            'bio'               => ['nullable', 'string'],
            'specialty'         => ['nullable', 'string', 'max:100'],
            'years_experience'  => ['sometimes', 'integer', 'min:0'],
            'service_ids'       => ['sometimes', 'array'],
            'service_ids.*'     => ['integer', 'exists:services,id'],
        ]);

        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => $data['password'],
                'phone'    => $data['phone'] ?? null,
            ]);

            $user->assignRole(UserRole::Barber->value);

            $barber = $user->barber()->create([
                'bio'              => $data['bio'] ?? null,
                'specialty'        => $data['specialty'] ?? null,
                'years_experience' => $data['years_experience'] ?? 0,
            ]);

            if (!empty($data['service_ids'])) {
                $barber->services()->sync($data['service_ids']);
            }

            return response()->json([
                'message' => 'Barbero creado correctamente.',
                'barber'  => new BarberResource($barber->load('user', 'services')),
            ], 201);
        });
    }

    public function show(int $id): JsonResponse
    {
        $barber = Barber::with(['user', 'services', 'schedules'])->find($id);

        if (! $barber) {
            return response()->json(['message' => 'Barbero no encontrado.'], 404);
        }

        return response()->json(['barber' => new BarberResource($barber)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $barber = Barber::find($id);

        if (! $barber) {
            return response()->json(['message' => 'Barbero no encontrado.'], 404);
        }

        $data = $request->validate([
            'bio'                  => ['sometimes', 'nullable', 'string'],
            'specialty'            => ['sometimes', 'nullable', 'string', 'max:100'],
            'years_experience'     => ['sometimes', 'integer', 'min:0'],
            'accepts_appointments' => ['sometimes', 'boolean'],
            'service_ids'          => ['sometimes', 'array'],
            'service_ids.*'        => ['integer', 'exists:services,id'],
        ]);

        $barber->update($data);

        if (isset($data['service_ids'])) {
            $barber->services()->sync($data['service_ids']);
        }

        return response()->json([
            'message' => 'Barbero actualizado.',
            'barber'  => new BarberResource($barber->fresh()->load('user', 'services')),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $barber = Barber::find($id);

        if (! $barber) {
            return response()->json(['message' => 'Barbero no encontrado.'], 404);
        }

        $barber->delete();

        return response()->json(['message' => 'Barbero eliminado.']);
    }
}
