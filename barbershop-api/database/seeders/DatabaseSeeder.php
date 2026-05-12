<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            AdminUserSeeder::class,
            ServicesSeeder::class,
            DynamicPriceRulesSeeder::class,
            BarberSeeder::class,
            AppointmentsSeeder::class,
        ]);
    }
}
