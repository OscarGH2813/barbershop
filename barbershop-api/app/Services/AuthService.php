<?php

namespace App\Services;

use App\DTOs\Auth\RegisterDTO;
use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function register(RegisterDTO $dto): array
    {
        $user = $this->userRepository->create([
            'name'     => $dto->name,
            'email'    => $dto->email,
            'phone'    => $dto->phone,
            'password' => $dto->password, // el cast 'hashed' en el modelo lo encripta automáticamente
        ]);

        $user->assignRole(UserRole::Client->value);

        // Inicializa el registro de fidelización vacío al registrarse
        $user->loyalty()->create(['completed_count' => 0]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user->load('roles'),
            'token' => $token,
        ];
    }

    /**
     * @throws AuthenticationException si las credenciales son inválidas o el usuario está inactivo
     */
    public function login(string $email, string $password): array
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new AuthenticationException('Credenciales inválidas.');
        }

        if (! $user->is_active) {
            throw new AuthenticationException('Tu cuenta ha sido desactivada. Contacta con el administrador.');
        }

        // Revocar todos los tokens anteriores antes de emitir uno nuevo (seguridad)
        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user->load('roles'),
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        // Solo revocar el token actual, no todos (permite múltiples dispositivos si se desea)
        $user->currentAccessToken()->delete();
    }
}
