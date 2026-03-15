<?php

namespace Database\Factories;

use App\Models\Course; // <--- THIS IS THE MISSING PIECE
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            // Now that we imported the class above, this line will work:
            'course_id' => Course::factory(), 
            'gender' => fake()->randomElement(['Male', 'Female']),
            'enrollment_date' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}   