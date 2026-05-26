<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'department_name' => $this->faker->company() . ' Department',

        // Generates a unique 3-letter uppercase code (e.g., "CHM", "BUS", "XKB")
        'department_code' => strtoupper($this->faker->unique()->lexify('???')),
    ];
}
}
