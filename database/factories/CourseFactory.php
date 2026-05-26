<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    // A quick list of realistic courses to pull from randomly
    $courses = [
        'Introduction to Computer Science',
        'Data Structures and Algorithms',
        'Web Development with Laravel',
        'Database Management Systems',
        'Cybersecurity Fundamentals',
        'Discrete Mathematics',
        'Software Engineering Principles'
    ];

    return [
        'course_name' => $this->faker->randomElement($courses),

        // Generates a realistic code like "CSC-482" or "ENG-109"
        'course_code' => strtoupper($this->faker->unique()->lexify('???')) . '-' . $this->faker->numberBetween(100, 499),
    ];
}
}
