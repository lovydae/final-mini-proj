<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendances extends Model
{
    protected $table = 'attendances';

    protected $fillable = [
        'student_number',
        'attendance_date',
        'status',
        'remarks'
    ];
}