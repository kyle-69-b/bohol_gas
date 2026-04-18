<?php
// database/seeders/RolePermissionSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view price reports',
            'submit price report',
            'verify price report',
            'manage stations',
            'view reports',
            'export pdf',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $observerRole = Role::firstOrCreate(['name' => 'observer', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // Assign permissions to roles
        $userRole->syncPermissions(['submit price report', 'view price reports']);
        $observerRole->syncPermissions(['view price reports', 'verify price report', 'view reports']);
        $adminRole->syncPermissions(Permission::all());

        $this->command->info('✅ Roles and permissions seeded successfully!');
    }
}
