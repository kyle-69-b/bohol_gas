<?php
// database/seeders/AdminUserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@boholgas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Assign admin role
        $admin->assignRole('admin');

        // Create observer user
        $observer = User::create([
            'name' => 'Observer User',
            'email' => 'observer@boholgas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Assign observer role
        $observer->assignRole('observer');

        // Create regular user
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@boholgas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Assign user role
        $user->assignRole('user');

        $this->command->info('Users seeded successfully!');
        $this->command->info('Admin: admin@boholgas.com / password123');
        $this->command->info('Observer: observer@boholgas.com / password123');
        $this->command->info('User: user@boholgas.com / password123');
    }
}
