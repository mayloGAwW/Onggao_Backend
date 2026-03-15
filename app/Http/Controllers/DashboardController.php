<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\SchoolDay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'stats' => [
                'totalStudents' => Student::count(),
                'totalCourses' => Course::count(),
            ],

            // LINE CHART: Attendance patterns
            'attendanceData' => SchoolDay::orderBy('date', 'asc')
                ->get(['date', 'attendance_count']),

            // PIE CHART: Distribution across courses
            'courseDistribution' => Course::withCount('students')
                ->get()
                ->map(fn($course) => [
                    'name' => $course->name,
                    'count' => $course->students_count
                ]),

            // BAR CHART: Enrollment trends
            'enrollmentData' => Student::selectRaw("DATE_FORMAT(enrollment_date, '%b %Y') as month, count(*) as count")
                ->groupBy('month')
                ->orderByRaw("MIN(enrollment_date) ASC")
                ->get(),

            // UPDATED: Now taking exactly 10 for the dashboard table
            'recentStudents' => Student::with('course')
                ->latest('enrollment_date')
                ->take(10) 
                ->get(),

            // FULL DIRECTORY: Still sending all for the search modal
            'allStudents' => Student::with('course')
                ->orderBy('name', 'asc')
                ->get(),
        ]);
    }
}