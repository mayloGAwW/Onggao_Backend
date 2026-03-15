<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- Add this
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory; // <--- Add this inside the class

    protected $fillable = ['name', 'email', 'course_id', 'gender', 'enrollment_date'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}