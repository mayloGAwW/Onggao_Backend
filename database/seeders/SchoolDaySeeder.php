<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolDay;
use Carbon\Carbon;

class SchoolDaySeeder extends Seeder
{
    public function run(): void
    {
        // Generate attendance for the last 30 days
        for ($i = 30; $i >= 0; $i--) {
            SchoolDay::create([
                'date' => Carbon::now()->subDays($i)->format('Y-m-d'),
                'attendance_count' => rand(400, 495), // Random attendance out of 500
                'event_name' => rand(1, 10) > 8 ? 'Campus Event' : null,
            ]);
        }
    }
}