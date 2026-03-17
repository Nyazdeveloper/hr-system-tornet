<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => $this->faker->name(),
            'email'       => $this->faker->unique()->safeEmail(),
            'salary'      => $this->faker->numberBetween(1000, 10000),
            'position_id' => \App\Models\Position::inRandomOrder()->first()?->id ?? 1,
            'manager_id'  => null,
            'is_founder'  => false,
        ];
    }
}