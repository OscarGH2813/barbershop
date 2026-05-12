<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@barbershop.com'],
            [
                'name'     => 'Administrador',
                'password' => 'Admin1234!',
                'is_active'=> true,
            ]
        );

        $admin->assignRole(UserRole::Admin->value);

        $this->command->info("Admin creado: admin@barbershop.com / Admin1234!");
    }
}
