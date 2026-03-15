<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $courseIds = Course::pluck('id')->toArray();

        for ($i = 0; $i < 500; $i++) {
            Student::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'gender' => $faker->randomElement(['Male', 'Female']),
                'course_id' => $faker->randomElement($courseIds),
                'enrollment_date' => $faker->dateTimeBetween('-1 year', 'now'),
            ]);
        }
    }
}