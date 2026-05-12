<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name'             => 'Corte de pelo',
                'description'      => 'Corte clásico o moderno adaptado a tu estilo.',
                'duration_minutes' => 30,
                'base_price'       => 10.00,
                'max_price'        => 18.00,
                'is_active'        => true,
                'sort_order'       => 1,
            ],
            [
                'name'             => 'Arreglo de barba',
                'description'      => 'Perfilado y arreglo profesional de barba.',
                'duration_minutes' => 20,
                'base_price'       => 7.00,
                'max_price'        => 12.00,
                'is_active'        => true,
                'sort_order'       => 2,
            ],
            [
                'name'             => 'Corte + Barba',
                'description'      => 'Servicio completo: corte de pelo y arreglo de barba.',
                'duration_minutes' => 45,
                'base_price'       => 15.00,
                'max_price'        => 28.00,
                'is_active'        => true,
                'sort_order'       => 3,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }

        $this->command->info('Servicios creados correctamente.');
    }
}
