<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolDay extends Model
{
    //
    protected $fillable = ['date', 'status', 'attendance_count'];
}
