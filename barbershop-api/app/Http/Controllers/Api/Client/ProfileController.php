<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($request->user()->load('loyalty')),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'  => ['sometimes', 'string', 'min:2', 'max:100'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'email' => ['sometimes', 'email', Rule::unique('users')->ignore($request->user()->id)],
        ]);

        $request->user()->update($data);

        return response()->json([
            'message' => 'Perfil actualizado correctamente.',
            'user'    => new UserResource($request->user()->fresh()),
        ]);
    }
}
