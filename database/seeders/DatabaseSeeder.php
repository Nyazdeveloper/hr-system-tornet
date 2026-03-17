<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name'  => 'Admin User',
            'email' => 'admin@hr.com',
            'password' => bcrypt('password123'),
        ]);

        // Create positions first
        Position::factory(10)->create();

        // Create the founder (no manager)
        $founder = Employee::create([
            'name'        => 'Dr. John Founder',
            'email'       => 'founder@company.com',
            'salary'      => 15000,
            'position_id' => Position::first()->id,
            'manager_id'  => null,
            'is_founder'  => true,
        ]);

        // Create managers reporting to founder
        $managers = Employee::factory(5)->create([
            'manager_id' => $founder->id,
            'is_founder' => false,
        ]);

        // Create regular employees reporting to managers
        foreach ($managers as $manager) {
            Employee::factory(4)->create([
                'manager_id' => $manager->id,
                'is_founder' => false,
            ]);
        }
    }
}