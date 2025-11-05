<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Department;

class EmployeeFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'position' => $this->faker->jobTitle(),
            'salary' => $this->faker->numberBetween(3000000,20000000),
            'department_id' => Department::inRandomOrder()->first()?->id ?? Department::factory(),
        ];
    }
}
