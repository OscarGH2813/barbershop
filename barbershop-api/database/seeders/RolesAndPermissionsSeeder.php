<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos antes de recrearlos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permisos granulares
        $permissions = [
            // Usuarios
            'users.view', 'users.create', 'users.edit', 'users.delete',
            // Barberos
            'barbers.view', 'barbers.create', 'barbers.edit', 'barbers.delete',
            // Servicios
            'services.view', 'services.create', 'services.edit', 'services.delete',
            // Citas
            'appointments.view_all', 'appointments.view_own',
            'appointments.create', 'appointments.cancel', 'appointments.complete',
            // Precios
            'price_rules.view', 'price_rules.manage',
            // Festivos
            'holidays.view', 'holidays.manage',
            // Estadísticas
            'dashboard.view',
            // Fidelización
            'loyalty.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ── Rol Admin — acceso total ──────────────────────────────────────────
        $admin = Role::firstOrCreate(['name' => UserRole::Admin->value]);
        $admin->syncPermissions(Permission::all());

        // ── Rol Barbero ───────────────────────────────────────────────────────
        $barber = Role::firstOrCreate(['name' => UserRole::Barber->value]);
        $barber->syncPermissions([
            'appointments.view_own',
            'appointments.cancel',
            'appointments.complete',
            'services.view',
        ]);

        // ── Rol Cliente ───────────────────────────────────────────────────────
        $client = Role::firstOrCreate(['name' => UserRole::Client->value]);
        $client->syncPermissions([
            'appointments.view_own',
            'appointments.create',
            'appointments.cancel',
            'services.view',
            'loyalty.view',
        ]);

        $this->command->info('Roles y permisos creados correctamente.');
    }
}
