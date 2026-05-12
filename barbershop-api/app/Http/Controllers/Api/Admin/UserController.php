<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $users = $this->userRepository->paginate(15, $request->only(['role', 'search', 'is_active']));

        return response()->json([
            'users' => UserResource::collection($users),
            'meta'  => [
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
                'total'        => $users->total(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $user = $this->userRepository->findById($id);

        if (! $user) {
            return response()->json(['message' => 'Usuario no encontrado.'], 404);
        }

        return response()->json(['user' => new UserResource($user->load('roles', 'barber'))]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = $this->userRepository->findById($id);

        if (! $user) {
            return response()->json(['message' => 'Usuario no encontrado.'], 404);
        }

        $data = $request->validate([
            'name'      => ['sometimes', 'string', 'max:100'],
            'email'     => ['sometimes', 'email', Rule::unique('users')->ignore($id)],
            'phone'     => ['sometimes', 'nullable', 'string', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $user = $this->userRepository->update($user, $data);

        return response()->json(['message' => 'Usuario actualizado.', 'user' => new UserResource($user)]);
    }

    public function destroy(int $id): JsonResponse
    {
        $user = $this->userRepository->findById($id);

        if (! $user) {
            return response()->json(['message' => 'Usuario no encontrado.'], 404);
        }

        $this->userRepository->delete($user);

        return response()->json(['message' => 'Usuario eliminado.']);
    }

    // El store de usuarios desde admin tiene su propia lógica
    public function store(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Usa el endpoint de registro para crear usuarios.'], 405);
    }
}
