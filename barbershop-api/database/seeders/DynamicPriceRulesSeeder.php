<?php

namespace Database\Seeders;

use App\Models\DynamicPriceRule;
use Illuminate\Database\Seeder;

class DynamicPriceRulesSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            [
                'name'       => 'Fin de semana',
                'type'       => 'weekend',
                'increment'  => 2.00,
                'conditions' => null,
                'is_active'  => true,
                'priority'   => 1,
            ],
            [
                'name'       => 'Reserva con menos de 24h de antelación',
                'type'       => 'hours_before',
                'increment'  => 4.00,
                'conditions' => ['hours' => 24],
                'is_active'  => true,
                'priority'   => 2,
            ],
            [
                'name'       => 'Semana previa a Navidad',
                'type'       => 'date_range',
                'increment'  => 6.00,
                'conditions' => [
                    'annual'     => true,
                    'start_mmdd' => '12-17',
                    'end_mmdd'   => '12-24',
                ],
                'is_active'  => true,
                'priority'   => 3,
            ],
            [
                'name'       => 'Semana previa a Año Nuevo',
                'type'       => 'date_range',
                'increment'  => 6.00,
                'conditions' => [
                    'annual'     => true,
                    'start_mmdd' => '12-25',
                    'end_mmdd'   => '12-31',
                ],
                'is_active'  => true,
                'priority'   => 4,
            ],
        ];

        foreach ($rules as $rule) {
            DynamicPriceRule::firstOrCreate(['name' => $rule['name']], $rule);
        }

        $this->command->info('Reglas de precios dinámicos creadas.');
    }
}
