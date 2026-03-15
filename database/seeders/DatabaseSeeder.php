<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Student;
use App\Models\SchoolDay;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
 public function run(): void
{
    // Create the Admin User Manually (Bypassing the missing Factory)
    \App\Models\User::create([
        'name' => 'Laica Onggao',
        'email' => 'laica@admin.com',
        'password' => \Illuminate\Support\Facades\Hash::make('PeW!33ii.'),
    ]);

    // Run the Custom Seeders
    $this->call([
        CourseSeeder::class,
        StudentSeeder::class,
        SchoolDaySeeder::class,
    ]);
}
}