<?php

namespace App\DTOs\Auth;

// DTO inmutable: una vez creado, sus propiedades no cambian.
// Usar readonly garantiza eso a nivel de lenguaje en PHP 8.4.
readonly class RegisterDTO
{
    public function __construct(
        public string  $name,
        public string  $email,
        public string  $password,
        public ?string $phone = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name:     $data['name'],
            email:    $data['email'],
            password: $data['password'],
            phone:    $data['phone'] ?? null,
        );
    }
}
