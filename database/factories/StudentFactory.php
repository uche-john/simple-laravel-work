<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'first_name'   => $this->faker->firstName(),
        'last_name'    => $this->faker->lastName(),
        // Generates a unique, realistic code like "STU-83920" or an uppercase alphanumeric string
        'student_code' => 'STU-' . $this->faker->unique()->numberBetween(10000, 99999),
    ];
}
}
