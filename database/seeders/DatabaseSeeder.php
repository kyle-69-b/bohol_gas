<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Run all seeders in correct order
        $this->call([
            RolePermissionSeeder::class,  // First create roles
            StationSeeder::class,          // Then stations
            UserSeeder::class,             // Then users (needs roles)
        ]);
    }
}
