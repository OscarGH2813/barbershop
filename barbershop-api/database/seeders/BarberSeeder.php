<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Barber;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class BarberSeeder extends Seeder
{
    public function run(): void
    {
        $barbersData = [
            [
                'name'     => 'Carlos Martínez',
                'email'    => 'carlos@barbershop.com',
                'password' => 'Barber1234!',
                'barber'   => [
                    'specialty'        => 'Degradados y fades',
                    'bio'              => 'Más de 8 años transformando looks con precisión y estilo.',
                    'years_experience' => 8,
                ],
            ],
            [
                'name'     => 'Miguel Torres',
                'email'    => 'miguel@barbershop.com',
                'password' => 'Barber1234!',
                'barber'   => [
                    'specialty'        => 'Barbas clásicas y arreglos',
                    'bio'              => 'Especialista en barbas y cortes clásicos tradicionales.',
                    'years_experience' => 5,
                ],
            ],
        ];

        $serviceIds = Service::pluck('id')->toArray();

        // Horarios L-V 09:00-19:00, Sáb 10:00-16:00
        $schedules = [
            ['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '19:00', 'is_active' => true],
            ['day_of_week' => 2, 'start_time' => '09:00', 'end_time' => '19:00', 'is_active' => true],
            ['day_of_week' => 3, 'start_time' => '09:00', 'end_time' => '19:00', 'is_active' => true],
            ['day_of_week' => 4, 'start_time' => '09:00', 'end_time' => '19:00', 'is_active' => true],
            ['day_of_week' => 5, 'start_time' => '09:00', 'end_time' => '19:00', 'is_active' => true],
            ['day_of_week' => 6, 'start_time' => '10:00', 'end_time' => '16:00', 'is_active' => true],
            ['day_of_week' => 7, 'start_time' => '09:00', 'end_time' => '14:00', 'is_active' => false],
        ];

        foreach ($barbersData as $bd) {
            $user = User::firstOrCreate(
                ['email' => $bd['email']],
                [
                    'name'      => $bd['name'],
                    'password'  => $bd['password'],
                    'is_active' => true,
                ]
            );

            $user->assignRole(UserRole::Barber->value);

            $barber = Barber::firstOrCreate(
                ['user_id' => $user->id],
                $bd['barber']
            );

            $barber->services()->sync($serviceIds);

            foreach ($schedules as $sched) {
                $barber->schedules()->updateOrCreate(
                    ['day_of_week' => $sched['day_of_week']],
                    $sched
                );
            }
        }

        $this->command->info('Barberos creados: carlos@barbershop.com / miguel@barbershop.com (pass: Barber1234!)');
    }
}
