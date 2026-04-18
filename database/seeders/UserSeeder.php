<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@boholgas.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@boholgas.com',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Create Observer User
        $observer = User::updateOrCreate(
            ['email' => 'observer@boholgas.com'],
            [
                'name' => 'Observer User',
                'email' => 'observer@boholgas.com',
                'password' => Hash::make('observer123'),
                'email_verified_at' => now(),
            ]
        );
        $observer->assignRole('observer');

        // Create Regular User
        $user = User::updateOrCreate(
            ['email' => 'user@boholgas.com'],
            [
                'name' => 'Regular User',
                'email' => 'user@boholgas.com',
                'password' => Hash::make('user123'),
                'email_verified_at' => now(),
            ]
        );
        $user->assignRole('user');

        $this->command->info('✅ Users created successfully!');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('📧 Admin:    admin@boholgas.com / admin123');
        $this->command->info('📧 Observer: observer@boholgas.com / observer123');
        $this->command->info('📧 User:     user@boholgas.com / user123');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}
