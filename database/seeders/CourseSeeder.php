<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['name' => 'BS in Information Technology', 'code' => 'BSIT'],
            ['name' => 'BS in Computer Science', 'code' => 'BSCS'],
            ['name' => 'BS in Information Systems', 'code' => 'BSIS'],
            ['name' => 'BS in Civil Engineering', 'code' => 'BSCE'],
            ['name' => 'BS in Electrical Engineering', 'code' => 'BSEE'],
            ['name' => 'BS in Mechanical Engineering', 'code' => 'BSME'],
            ['name' => 'BS in Accountancy', 'code' => 'BSA'],
            ['name' => 'BS in Hospitality Management', 'code' => 'BSHM'],
            ['name' => 'BS in Nursing', 'code' => 'BSN'],
            ['name' => 'BS in Psychology', 'code' => 'BSPsych'],
            ['name' => 'BS in Biology', 'code' => 'BSBio'],
            ['name' => 'BS in Criminology', 'code' => 'BSCrim'],
            ['name' => 'BS in Architecture', 'code' => 'BSArch'],
            ['name' => 'Bachelor of Secondary Education', 'code' => 'BSEd'],
            ['name' => 'BS in Marine Biology', 'code' => 'BSMB'],
            ['name' => 'BS in Pharmacy', 'code' => 'BSPharma'],
            ['name' => 'BS in Medical Technology', 'code' => 'BSMT'],
            ['name' => 'BS in Agriculture', 'code' => 'BSAgr'],
            ['name' => 'BS in Entrepreneurship', 'code' => 'BSEntrep'],
            ['name' => 'BS in Tourism Management', 'code' => 'BSTM'],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}